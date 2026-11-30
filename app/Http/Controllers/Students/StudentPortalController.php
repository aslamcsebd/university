<?php

namespace App\Http\Controllers\Students;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\BookIssue;
use App\Models\ClassSchedule;
use App\Models\DocumentGeneration;
use App\Models\ExamSchedule;
use App\Models\FeeAssignment;
use App\Models\HostelAllocation;
use App\Models\LeaveApplication;
use App\Models\Notice;
use App\Models\Payment;
use App\Models\ScholarshipApplication;
use App\Models\SessionCourse;
use App\Models\Student;
use App\Models\StudentAttendance;
use App\Models\StudentCourseEnrollment;
use App\Models\StudentResult;
use App\Models\StudentSemesterSummary;
use App\Models\StudyContent;
use App\Models\TransportAllocation;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class StudentPortalController extends Controller
{
    private const PER_PAGE = 15;

    public function index(Request $request): View
    {
        $student = $this->student($request, [
            'student_id', 'first_name', 'last_name', 'email', 'phone', 'dob', 'gender', 'blood_group', 'address',
            'guardian_name', 'guardian_phone', 'guardian_relation', 'admission_date',
            'status', 'program_id', 'batch_id', 'current_semester_id',
        ])->load(['program:id,name,department_id', 'program.department:id,name', 'batch:id,name', 'currentSemester:id,name']);

        return view('student-portal.index', compact('student'));
    }

    public function courses(Request $request): View
    {
        $student = $this->student($request);
        $semesters = $student->enrollments()->where('is_active', true)
            ->select('id', 'semester_id', 'section_id', 'enrolled_at', 'status')
            ->with(['semester:id,name', 'section:id,name'])
            ->orderByDesc('enrolled_at')->orderByDesc('id')->simplePaginate(self::PER_PAGE, pageName: 'semesters')->withQueryString();
        $courses = $student->courseEnrollments()->where('is_active', true)
            ->select('id', 'session_course_id', 'enrolled_at', 'status')
            ->with(['sessionCourse:id,course_id,semester_id', 'sessionCourse.course:id,name,code,credit_hours', 'sessionCourse.semester:id,name'])
            ->orderByDesc('enrolled_at')->orderByDesc('id')->simplePaginate(self::PER_PAGE, pageName: 'courses')->withQueryString();
        $sectionCourses = $this->sectionCourses($student, ['active', 'completed'])
            ->select('id', 'course_id', 'section_id', 'semester_id')
            ->with(['course:id,name,code,credit_hours', 'section:id,name', 'semester:id,name'])
            ->orderByDesc('created_at')->orderByDesc('id')->simplePaginate(self::PER_PAGE, pageName: 'section_courses')->withQueryString();

        return view('student-portal.courses', compact('semesters', 'courses', 'sectionCourses'));
    }

    public function schedule(Request $request): View
    {
        $student = $this->student($request);
        $courseIds = $this->courseIds($student, current: true);
        $classes = ClassSchedule::whereIn('session_course_id', $courseIds)->where('is_active', true)
            ->whereHas('sessionCourse.semester', fn (Builder $semester) => $semester->where('is_current', true))
            ->select('id', 'session_course_id', 'room_id', 'day_of_week', 'start_time', 'end_time')
            ->with(['sessionCourse:id,course_id', 'sessionCourse.course:id,name', 'room:id,name'])
            ->orderBy('day_of_week')->orderBy('start_time')->orderBy('id')
            ->simplePaginate(self::PER_PAGE, pageName: 'classes')->withQueryString();
        $exams = ExamSchedule::whereIn('session_course_id', $courseIds)->where('is_published', true)->where('status', 'active')
            ->where('date', '>=', today())
            ->select('id', 'session_course_id', 'room_id', 'date', 'start_time', 'end_time')
            ->with(['sessionCourse:id,course_id', 'sessionCourse.course:id,name', 'room:id,name'])
            ->orderBy('date')->orderBy('start_time')->orderBy('id')
            ->simplePaginate(self::PER_PAGE, pageName: 'exams')->withQueryString();

        return view('student-portal.schedule', compact('classes', 'exams'));
    }

    public function attendance(Request $request): View
    {
        $student = $this->student($request);
        $records = StudentAttendance::where('student_id', $student->id)->where('is_active', true)
            ->select('id', 'session_course_id', 'date', 'status')
            ->with(['sessionCourse:id,course_id', 'sessionCourse.course:id,name,code'])
            ->orderByDesc('date')->orderByDesc('id')->simplePaginate(self::PER_PAGE);

        return view('student-portal.attendance', compact('records'));
    }

    public function results(Request $request): View
    {
        $student = $this->student($request);
        $results = StudentResult::where('student_id', $student->id)->where('is_published', true)->where('status', 'active')
            ->select('id', 'semester_id', 'session_course_id', 'obtained_marks', 'total_marks', 'letter_grade', 'gpa_point', 'is_pass')
            ->with(['sessionCourse:id,course_id', 'sessionCourse.course:id,name,code', 'semester:id,name'])
            ->orderByDesc('published_at')->orderByDesc('id')->simplePaginate(self::PER_PAGE, pageName: 'results')->withQueryString();
        $summaries = StudentSemesterSummary::where('student_id', $student->id)->where('is_published', true)->where('status', 'active')
            ->select('id', 'semester_id', 'semester_gpa', 'cgpa', 'total_credits_earned')
            ->with('semester:id,name')
            ->latest()->orderByDesc('id')->simplePaginate(self::PER_PAGE, pageName: 'summaries')->withQueryString();

        return view('student-portal.results', compact('results', 'summaries'));
    }

    public function fees(Request $request): View
    {
        $student = $this->student($request);
        $fees = FeeAssignment::where('student_id', $student->id)->where('is_active', true)
            ->select('id', 'fee_type_id', 'semester_id', 'net_amount', 'paid_amount', 'due_date', 'status')
            ->with(['feeType:id,name', 'semester:id,name'])
            ->orderByDesc('due_date')->orderByDesc('id')->simplePaginate(self::PER_PAGE, pageName: 'fees')->withQueryString();
        $payments = Payment::where('student_id', $student->id)->where('status', 'active')
            ->select('id', 'receipt_no', 'paid_at', 'amount', 'payment_method')
            ->orderByDesc('paid_at')->orderByDesc('id')->simplePaginate(self::PER_PAGE, pageName: 'payments')->withQueryString();
        $scholarships = ScholarshipApplication::where('student_id', $student->id)->where('is_active', true)
            ->select('id', 'scholarship_id', 'semester_id', 'created_at', 'status')->with(['scholarship:id,name', 'semester:id,name'])
            ->latest()->orderByDesc('id')->simplePaginate(self::PER_PAGE, pageName: 'scholarships')->withQueryString();

        return view('student-portal.fees', compact('fees', 'payments', 'scholarships'));
    }

    public function resources(Request $request): View
    {
        $student = $this->student($request);
        $materials = $this->publishedResources(StudyContent::query(), $student)
            ->select('id', 'session_course_id', 'title', 'description', 'file_path')
            ->with(['sessionCourse:id,course_id', 'sessionCourse.course:id,name'])
            ->latest()->orderByDesc('id')->simplePaginate(self::PER_PAGE, pageName: 'materials')->withQueryString();
        $assignments = $this->publishedResources(Assignment::query(), $student)
            ->select('id', 'session_course_id', 'title', 'description', 'due_date', 'max_marks', 'attachment_path')
            ->with(['sessionCourse:id,course_id', 'sessionCourse.course:id,name'])
            ->orderByDesc('due_date')->orderByDesc('id')->simplePaginate(self::PER_PAGE, pageName: 'assignments')->withQueryString();

        return view('student-portal.resources', compact('materials', 'assignments'));
    }

    public function downloadMaterial(Request $request, string $material): StreamedResponse
    {
        $record = $this->publishedResources(StudyContent::query(), $this->student($request))
            ->findOrFail($material, ['id', 'file_path']);

        return $this->download($record->file_path, 'study-materials/');
    }

    public function downloadAssignment(Request $request, string $assignment): StreamedResponse
    {
        $record = $this->publishedResources(Assignment::query(), $this->student($request))
            ->findOrFail($assignment, ['id', 'attachment_path']);

        return $this->download($record->attachment_path, 'assignments/');
    }

    public function services(Request $request): View
    {
        $student = $this->student($request);
        $books = BookIssue::where('is_active', true)
            ->whereHas('member', fn (Builder $member) => $member->where('person_type', 'student')->where('person_id', $student->id))
            ->select('id', 'book_id', 'issue_date', 'due_date', 'return_date', 'fine_amount', 'fine_paid', 'status')->with('book:id,title')
            ->orderByDesc('issue_date')->orderByDesc('id')->simplePaginate(self::PER_PAGE, pageName: 'books')->withQueryString();
        $hostel = HostelAllocation::where('person_type', 'student')->where('person_id', $student->id)->where('is_active', true)
            ->select('id', 'room_id', 'move_in_date', 'move_out_date', 'status')->with(['room:id,room_number,hostel_id', 'room.hostel:id,name'])
            ->orderByDesc('move_in_date')->orderByDesc('id')->simplePaginate(self::PER_PAGE, pageName: 'hostel')->withQueryString();
        $transport = TransportAllocation::where('person_type', 'student')->where('person_id', $student->id)
            ->select('id', 'route_id', 'stop_id', 'start_date', 'end_date', 'is_active')->with(['route:id,name', 'stop:id,name,pickup_time'])
            ->orderByDesc('start_date')->orderByDesc('id')->simplePaginate(self::PER_PAGE, pageName: 'transport')->withQueryString();
        $leave = LeaveApplication::where('applicant_id', $request->user()->id)->where('applicant_type', 'student')->where('is_active', true)
            ->select('id', 'leave_type_id', 'from_date', 'to_date', 'days_count', 'status')->with('leaveType:id,name')
            ->orderByDesc('from_date')->orderByDesc('id')->simplePaginate(self::PER_PAGE, pageName: 'leave')->withQueryString();
        $documents = DocumentGeneration::where('student_id', $student->id)->where('status', 'active')
            ->select('id', 'semester_id', 'document_type', 'certificate_no', 'generated_at')->with('semester:id,name')
            ->orderByDesc('generated_at')->orderByDesc('id')->simplePaginate(self::PER_PAGE, pageName: 'documents')->withQueryString();

        return view('student-portal.services', compact('books', 'hostel', 'transport', 'leave', 'documents'));
    }

    public function notices(Request $request): View
    {
        $this->student($request);
        $now = now();
        $notices = Notice::where('status', 'active')->whereIn('audience', ['students', 'all'])
            ->where('published_at', '<=', $now)
            ->where(fn (Builder $query) => $query->whereNull('expires_at')->orWhere('expires_at', '>', $now))
            ->select('id', 'title', 'content', 'published_at')
            ->orderByDesc('is_pinned')->orderByDesc('published_at')->orderByDesc('id')->simplePaginate(self::PER_PAGE);

        return view('student-portal.notices', compact('notices'));
    }

    private function student(Request $request, array $columns = []): Student
    {
        abort_unless($request->user()->hasRole('student'), 403);

        $records = Student::where('user_id', $request->user()->id)->where('is_active', true)
            ->limit(2)->get(['id', ...$columns]);
        abort_unless($records->count() === 1, 403, 'Your login needs an active student record. Contact the registrar.');

        return $records->first();
    }

    private function courseIds(Student $student, bool $current = false): Builder
    {
        $registrations = StudentCourseEnrollment::where('student_id', $student->id)->where('is_active', true)
            ->whereIn('status', $current ? ['enrolled'] : ['enrolled', 'completed', 'failed'])
            ->select('session_course_id');
        $sectionCourses = $this->sectionCourses($student, $current ? ['active'] : ['active', 'completed'])->select('id');

        return SessionCourse::where('status', 'active')
            ->where(fn (Builder $query) => $query->whereIn('id', $registrations)->orWhereIn('id', $sectionCourses))
            ->select('id');
    }

    private function sectionCourses(Student $student, array $statuses): Builder
    {
        $enrollments = $student->enrollments()->getQuery()->where('is_active', true)
            ->whereIn('status', $statuses)
            ->whereColumn('student_enrollments.semester_id', 'session_courses.semester_id')
            ->whereColumn('student_enrollments.section_id', 'session_courses.section_id')
            ->select('student_enrollments.id');
        $registered = $student->courseEnrollments()->getQuery()->select('session_course_id');

        return SessionCourse::where('status', 'active')->whereExists($enrollments)->whereNotIn('id', $registered);
    }

    private function publishedResources(Builder $query, Student $student): Builder
    {
        return $query->where('is_published', true)->where('status', 'active')
            ->whereIn('session_course_id', $this->courseIds($student));
    }

    private function download(?string $path, string $directory): StreamedResponse
    {
        abort_unless($path && str_starts_with($path, $directory) && dirname($path).'/' === $directory, 404);
        $disk = Storage::disk('local');
        if (! $disk->exists($path)) {
            $disk = Storage::disk('public');
        }
        abort_unless($disk->exists($path), 404);

        return $disk->download($path);
    }
}
