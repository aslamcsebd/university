<?php

namespace App\Http\Controllers\Admission;

use App\Http\Controllers\Controller;
use App\Models\AdmissionApplication;
use App\Models\AdmissionStatus;
use App\Models\AdmissionStatusHistory;
use App\Models\AcademicSession;
use App\Models\Program;
use App\Models\Student;
use App\Models\StudentStatusHistory;
use App\Models\University;
use App\Services\AccessManagement;
use App\Support\AdminDisplaySettings;
use App\Support\PermissionCatalog;
use App\Support\PersonOptions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AdmissionController extends Controller
{
    public function transferIndex(Request $request)
    {
        $eligibleStudents = Student::whereIn('status', ['active', 'transferred']);
        if ($request->has('person_options')) {
            return PersonOptions::search($request, $eligibleStudents, 'admissions.transfer.store', includeStatus: true);
        }
        $transfers = StudentStatusHistory::with('student.program')
            ->where(fn ($query) => $query->where('new_status', 'transferred')->orWhere('old_status', 'transferred'))
            ->latest()->orderByDesc('id')->paginate($this->adminRowsPerPage())->withQueryString();
        $studentOptions = collect();
        if (PermissionCatalog::canVisit($request->user(), 'admissions.transfer.store')) {
            $studentOptions = PersonOptions::initial($eligibleStudents, $request->old('student_id'), includeStatus: true);
        }

        return view('admission.transfer-in', compact('transfers', 'studentOptions'));
    }

    public function storeTransfer(Request $request)
    {
        $data = $request->validate([
            'student_id' => 'required|uuid',
            'direction' => 'required|in:in,out',
            'reason' => 'nullable|string|max:1000',
        ]);
        DB::transaction(function () use ($data, $request) {
            $student = Student::lockForUpdate()->find($data['student_id']);
            $returning = $data['direction'] === 'in';
            $from = $returning ? 'transferred' : 'active';
            $to = $returning ? 'active' : 'transferred';
            if ($student?->status !== $from) {
                throw ValidationException::withMessages(['student_id' => $returning
                    ? 'Choose a student who has transferred out.' : 'Choose a student with an active enrollment status.']);
            }
            $student->update(['status' => $to]);
            $student->statusHistory()->create([
                'old_status' => $from, 'new_status' => $to, 'reason' => $data['reason'] ?? null,
                'changed_by' => $request->user()->id, 'created_at' => now(),
            ]);
        }, 3);

        return back()->with('success', 'Transfer recorded.');
    }

    public function idCardsIndex(Request $request)
    {
        $data = $request->validate([
            'search' => 'nullable|string|max:255',
            'preview_student' => 'sometimes|uuid',
            'print_students' => 'sometimes|array|max:50',
            'print_students.*' => 'uuid|distinct',
        ]);
        $query = Student::select('id', 'student_id', 'first_name', 'last_name', 'program_id', 'batch_id')
            ->with(['program:id,name', 'batch:id,name'])
            ->active()->where('is_active', true)->latest()->orderByDesc('id');

        if (empty($data['preview_student']) && empty($data['print_students'])) {
            $search = trim($data['search'] ?? '');
            if ($search !== '') {
                $words = preg_split('/\s+/u', $search, -1, PREG_SPLIT_NO_EMPTY);
                $query->where(function ($matches) use ($search, $words) {
                    $matches->whereLike('student_id', $search.'%')->orWhere(function ($names) use ($words) {
                        foreach ($words as $word) {
                            $names->where(fn ($name) => $name->whereLike('first_name', '%'.$word.'%')
                                ->orWhereLike('last_name', '%'.$word.'%'));
                        }
                    });
                });
            }
            $students = $query->paginate($this->adminRowsPerPage())->withQueryString();

            return view('admission.id-cards', compact('students', 'search'));
        }

        $query->addSelect('photo');
        if (isset($data['preview_student'])) {
            $student = $query->whereKey($data['preview_student'])->firstOrFail();
        } else {
            $students = $query->whereKey($data['print_students'])->get();
            abort_if($students->isEmpty(), 404);
        }
        $university = University::current(['name', 'logo']);
        $universityName = $university?->name ?: (AdminDisplaySettings::layout()['general.university_name'] ?? config('app.name'));

        if (isset($student)) {
            return view('admission.id-card-preview', compact('student', 'university', 'universityName'));
        }

        return view('admission.print-id-cards', compact('students', 'university', 'universityName'));
    }

    public function index(Request $request)
    {
        $query = AdmissionApplication::with(['program:id,name', 'admissionStatus:id,name,color', 'academicSession:id,name'])
            ->latest()->orderByDesc('id');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('applicant_name', 'like', '%'.$request->search.'%')
                  ->orWhere('email', 'like', '%'.$request->search.'%');
            });
        }
        if ($request->filled('status'))  { $query->where('status_id', $request->status); }
        if ($request->filled('program')) { $query->where('program_id', $request->program); }
        if ($request->filled('session')) { $query->where('academic_session_id', $request->session); }

        $applications = $query->paginate($this->adminRowsPerPage(), [
            'id', 'program_id', 'academic_session_id', 'status_id', 'applicant_name', 'email', 'created_at', 'status',
        ])->withQueryString();
        $statuses = AdmissionStatus::select('id', 'name', 'color')->withCount('applications')
            ->orderBy('order')->orderBy('id')->get();
        $programs = Program::where('is_active', true)->orderBy('name')->get(['id', 'name', 'level']);
        $sessions = AcademicSession::latest()->orderByDesc('id')->get(['id', 'name']);

        return view('admission.index', compact('applications', 'statuses', 'programs', 'sessions'));
    }

    public function create()
    {
        $programs = Program::where('is_active', true)->with('department')->orderBy('name')->get();
        $sessions = AcademicSession::orderByDesc('created_at')->get();
        return view('admission.create', compact('programs', 'sessions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'program_id'          => 'required|exists:programs,id',
            'academic_session_id' => 'nullable|exists:academic_sessions,id',
            'applicant_name'      => 'required|string|max:255',
            'email'               => 'required|email',
            'phone'               => 'nullable|string|max:30',
            'dob'                 => 'nullable|date',
            'address'             => 'nullable|string',
            'remarks'             => 'nullable|string',
        ]);

        $defaultStatus = AdmissionStatus::orderBy('order')->first();
        $validated['status_id'] = $defaultStatus?->id;

        $application = AdmissionApplication::create($validated);

        // Record history
        AdmissionStatusHistory::create([
            'application_id' => $application->id,
            'status_id'      => $defaultStatus?->id,
            'changed_by'     => auth()->id(),
            'note'           => 'Application submitted',
            'created_at'     => now(),
        ]);

        return redirect()->route('admissions.show', $application)
            ->with('success', 'Application created successfully.');
    }

    public function show(AdmissionApplication $admission)
    {
        $admission->load(['program.department', 'admissionStatus', 'academicSession', 'statusHistory.admissionStatus', 'statusHistory.changedBy']);
        $statuses = AdmissionStatus::orderBy('order')->get();
        return view('admission.show', compact('admission', 'statuses'));
    }

    public function updateStatus(Request $request, AdmissionApplication $admission)
    {
        $request->validate([
            'status_id' => 'required|exists:admission_statuses,id',
            'note'      => 'nullable|string',
        ]);

        $admission->update([
            'status_id'   => $request->status_id,
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
            'remarks'     => $request->note,
        ]);

        AdmissionStatusHistory::create([
            'application_id' => $admission->id,
            'status_id'      => $request->status_id,
            'changed_by'     => auth()->id(),
            'note'           => $request->note,
            'created_at'     => now(),
        ]);

        return back()->with('success', 'Status updated.');
    }

    public function convert(Request $request, AdmissionApplication $admission)
    {
        if (!$admission->admissionStatus?->is_approval_trigger) {
            return back()->with('error', 'Application must be in an approved status to convert.');
        }

        app(AccessManagement::class)->validateDefaultRole($request->user(), 'student');
        $student = DB::transaction(fn () => $admission->convertToStudent());

        return redirect()->route('students.show', $student)
            ->with('success', 'Application converted to student successfully. Student ID: '.$student->student_id);
    }

    public function destroy(AdmissionApplication $admission)
    {
        $admission->delete();
        return redirect()->route('admissions.index')->with('success', 'Application deleted.');
    }
}
