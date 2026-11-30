<?php

namespace App\Http\Controllers\Study;

use App\Http\Controllers\Controller;
use App\Models\StudyContent;
use App\Models\Assignment;
use App\Models\ContentType;
use App\Models\SessionCourse;
use App\Support\PermissionCatalog;
use Illuminate\Http\Request;

class StudyController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $this->adminRowsPerPage();
        $tab = in_array($request->query('tab'), ['materials', 'assignments', 'types'], true)
            ? $request->query('tab')
            : 'materials';

        $contents = $assignments = $types = null;
        if ($tab === 'materials') {
            $contents = StudyContent::with(['sessionCourse.course', 'contentType'])->latest()->orderByDesc('id')->paginate($perPage)->withQueryString();
        } elseif ($tab === 'assignments') {
            $assignments = Assignment::with(['sessionCourse.course'])->latest()->orderByDesc('id')->paginate($perPage)->withQueryString();
        } else {
            $types = ContentType::latest()->orderByDesc('id')->paginate($perPage)->withQueryString();
        }

        $typeOptions = PermissionCatalog::canVisit($request->user(), 'study-materials.contents.store')
            ? ContentType::orderBy('name')->pluck('name', 'id')
            : collect();
        $courses = SessionCourse::with('course')->whereHas('semester', fn ($q) => $q->where('is_current', true))->get();

        return view('study.index', compact('tab', 'contents', 'assignments', 'types', 'typeOptions', 'courses'));
    }

    public function storeContent(Request $request)
    {
        $validated = $request->validate([
            'session_course_id' => 'required|exists:session_courses,id',
            'content_type_id'   => 'nullable|exists:content_types,id',
            'title'             => 'required|string|max:255',
            'description'       => 'nullable|string',
            'file'              => 'nullable|file|max:51200|mimes:pdf,doc,docx,ppt,pptx,zip,mp4',
        ]);

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $validated['file_path'] = $file->store('study-materials', 'local');
            $validated['file_size'] = round($file->getSize() / 1024, 1) . ' KB';
        }

        $validated['uploaded_by'] = auth()->id();
        StudyContent::create($validated);
        return back()->with('success', 'Material uploaded.');
    }

    public function destroyContent(StudyContent $content)
    {
        $content->delete();
        return back()->with('success', 'Material removed.');
    }

    public function storeAssignment(Request $request)
    {
        $validated = $request->validate([
            'session_course_id' => 'required|exists:session_courses,id',
            'title'             => 'required|string|max:255',
            'description'       => 'nullable|string',
            'due_date'          => 'required|date|after:today',
            'max_marks'         => 'nullable|numeric|min:0',
        ]);
        Assignment::create($validated);
        return back()->with('success', 'Assignment created.');
    }

    public function destroyAssignment(Assignment $assignment)
    {
        $assignment->delete();
        return back()->with('success', 'Assignment deleted.');
    }

    public function storeType(Request $request)
    {
        $request->validate(['name'=>'required|string|max:100|unique:content_types,name']);
        ContentType::create(['name'=>$request->name]);
        return back()->with('success', 'Content type added.');
    }
}
