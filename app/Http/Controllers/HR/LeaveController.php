<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use App\Models\LeaveApplication;
use App\Models\LeaveBalance;
use App\Models\LeaveType;
use App\Models\Staff;
use App\Models\Student;
use App\Support\PermissionCatalog;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class LeaveController extends Controller
{
    public function index(Request $request)
    {
        $studentLeave = $request->routeIs('leave.index');
        $prefix = $studentLeave ? 'leave' : 'staff-leave';
        $query = LeaveApplication::with(['applicant', 'leaveType'])
            ->where('applicant_type', $studentLeave ? 'student' : 'staff')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('leave_type')) {
            $query->where('leave_type_id', $request->leave_type);
        }

        $applications = $query->paginate(20)->withQueryString();
        $leaveTypes = LeaveType::where('is_active', true)->orderBy('name')->get();
        $applicantOptions = collect();
        if (PermissionCatalog::canVisit($request->user(), $prefix.'.store')) {
            $people = $studentLeave ? Student::active()->where('is_active', true) : Staff::active();
            $applicantOptions = $people->whereHas('user', fn ($query) => $query->where('is_active', true))->orderBy('first_name')->get()
                ->map(fn (Student|Staff $person) => [
                    'id' => $person->id, 'label' => $person->full_name,
                    'code' => $person instanceof Student ? $person->student_id : $person->employee_id,
                ]);
        }

        return view('hr.leave.index', compact('applications', 'leaveTypes', 'studentLeave', 'prefix', 'applicantOptions'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'person_id' => 'required|uuid',
            'leave_type_id' => ['required', Rule::exists('leave_types', 'id')->withoutTrashed()->where('is_active', true)],
            'from_date' => 'required|date_format:Y-m-d',
            'to_date' => 'required|date_format:Y-m-d',
            'reason' => 'nullable|string|max:2000',
        ]);
        if ($data['to_date'] < $data['from_date']) {
            throw ValidationException::withMessages(['to_date' => 'The end date must be on or after the start date.']);
        }
        $studentLeave = $request->routeIs('leave.store');
        DB::transaction(function () use ($data, $studentLeave) {
            $people = $studentLeave ? Student::active()->where('is_active', true) : Staff::active();
            $person = $people->whereHas('user', fn ($query) => $query->where('is_active', true))
                ->lockForUpdate()->find($data['person_id']);
            if (! $person) {
                throw ValidationException::withMessages(['person_id' => 'Choose an active applicant with a linked account.']);
            }

            $type = $studentLeave ? 'student' : 'staff';
            $overlap = LeaveApplication::where('applicant_id', $person->user_id)->where('applicant_type', $type)
                ->whereIn('status', ['pending', 'approved'])->whereDate('from_date', '<=', $data['to_date'])
                ->whereDate('to_date', '>=', $data['from_date'])->exists();
            if ($overlap) {
                throw ValidationException::withMessages(['from_date' => 'This applicant already has leave during those dates.']);
            }
            $days = Carbon::parse($data['from_date'])->diffInDays(Carbon::parse($data['to_date'])) + 1;
            if ($days > 999) {
                throw ValidationException::withMessages(['to_date' => 'The leave period is too long.']);
            }

            LeaveApplication::create(Arr::except($data, 'person_id') + [
                'applicant_id' => $person->user_id, 'applicant_type' => $type, 'days_count' => $days,
            ]);
        }, 3);

        return back()->with('success', 'Leave application saved.');
    }

    public function approve(Request $request, LeaveApplication $application)
    {
        return $this->review($request, $application, 'approved');
    }

    public function reject(Request $request, LeaveApplication $application)
    {
        return $this->review($request, $application, 'rejected');
    }

    private function review(Request $request, LeaveApplication $application, string $decision)
    {
        $type = $request->routeIs('leave.*') ? 'student' : 'staff';
        abort_unless($application->applicant_type === $type, 404);
        $data = $request->validate(['review_notes' => 'nullable|string|max:2000']);

        DB::transaction(function () use ($application, $decision, $request, $data) {
            $application = LeaveApplication::lockForUpdate()->findOrFail($application->id);
            if ($application->status !== 'pending') {
                throw ValidationException::withMessages(['status' => 'Only pending applications can be reviewed.']);
            }

            $application->update([
                'status' => $decision,
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
                'review_notes' => $data['review_notes'] ?? null,
            ]);

            if ($decision === 'approved' && $application->applicant_type === 'staff') {
                $staff = Staff::where('user_id', $application->applicant_id)->lockForUpdate()->first();
                if ($staff && $application->leaveType) {
                    $days = $application->leaveType->days_allowed;
                    $balance = LeaveBalance::withTrashed()->firstOrCreate(
                        ['staff_id' => $staff->id, 'leave_type_id' => $application->leave_type_id, 'year' => $application->from_date->year],
                        ['entitlement' => $days, 'used' => 0, 'balance' => $days],
                    );
                    $balance->update([
                        'used' => $balance->used + $application->days_count,
                        'balance' => $balance->balance - $application->days_count,
                    ]);
                }
            }
        }, 3);

        return back()->with('success', 'Leave '.$decision.'.');
    }
}
