@extends('layouts.academic')
@section('title', 'Single Enroll')
@section('heading', 'Single Enroll')

@section('content')
<div class="max-w-2xl">
<div class="bg-white rounded-xl border border-gray-200 p-7">
    <div class="text-sm font-bold text-slate-800 mb-5">📋 Enroll Single Student</div>
    <div class="flex flex-col gap-4">
        <div>
            <label class="form-label">Student</label>
            <select class="form-select"><option>Select Student</option><option>Alex Johnson (STU-001)</option><option>Sara Ahmed (STU-002)</option></select>
        </div>
        <div>
            <label class="form-label">Course</label>
            <select class="form-select"><option>Select Course</option><option>B.Sc Computer Science</option><option>B.A English</option></select>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="form-label">Semester</label>
                <select class="form-select"><option>Semester 1</option><option>Semester 2</option><option>Semester 3</option></select>
            </div>
            <div>
                <label class="form-label">Section</label>
                <select class="form-select"><option>Section A</option><option>Section B</option></select>
            </div>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div><label class="form-label">Enrollment Date</label><input type="date" class="form-input" value="2025-07-15"></div>
            <div><label class="form-label">Batch</label><input class="form-input" value="2025-2028"></div>
        </div>
        <div class="flex gap-3 mt-1">
            <button class="btn btn-secondary">Cancel</button>
            <button class="btn btn-primary ml-auto">Enroll Student</button>
        </div>
    </div>
</div>
</div>
@endsection
