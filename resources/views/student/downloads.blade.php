@extends('layouts.academic')
@section('title', 'Downloads')
@section('heading', 'Downloads')
@section('header-actions')
    <span class="text-xs text-gray-400 px-2 py-1.5">Semester 1 · 2025</span>
@endsection
@section('content')
@php
$files = [
    ['id'=>'DL-001','title'=>'Data Structures — Lecture Notes Week 1-4','subject'=>'CS201',  'type'=>'PDF', 'size'=>'2.4 MB','uploaded'=>'Jul 01, 2025','category'=>'Lecture Notes','staff'=>'Dr. Mitchell'],
    ['id'=>'DL-002','title'=>'Calculus II — Formula Sheet',             'subject'=>'MATH202','type'=>'PDF', 'size'=>'0.8 MB','uploaded'=>'Jul 02, 2025','category'=>'Reference',   'staff'=>'Prof. Okafor'],
    ['id'=>'DL-003','title'=>'Physics Lab Manual — Semester 1',         'subject'=>'PHY101', 'type'=>'PDF', 'size'=>'5.1 MB','uploaded'=>'Jun 28, 2025','category'=>'Lab Manual',  'staff'=>'Dr. Nair'],
    ['id'=>'DL-004','title'=>'Database Systems — ER Diagram Templates', 'subject'=>'CS301',  'type'=>'ZIP', 'size'=>'1.2 MB','uploaded'=>'Jul 05, 2025','category'=>'Templates',   'staff'=>'Dr. Yusuf'],
    ['id'=>'DL-005','title'=>'Software Engineering — UML Slides',       'subject'=>'CS302',  'type'=>'PPTX','size'=>'8.3 MB','uploaded'=>'Jul 03, 2025','category'=>'Slides',      'staff'=>'Mr. Hargreaves'],
    ['id'=>'DL-006','title'=>'Mid-Term Exam Syllabus',                  'subject'=>'ALL',    'type'=>'PDF', 'size'=>'0.3 MB','uploaded'=>'Jul 08, 2025','category'=>'Exam',        'staff'=>'Admin'],
    ['id'=>'DL-007','title'=>'Academic Calendar 2025',                  'subject'=>'ALL',    'type'=>'PDF', 'size'=>'0.5 MB','uploaded'=>'Jan 01, 2025','category'=>'General',     'staff'=>'Admin'],
];
$typeIcons=['PDF'=>'📄','ZIP'=>'🗜','PPTX'=>'📊','DOCX'=>'📝'];
$typeClasses=['PDF'=>'bg-red-100 text-red-700','ZIP'=>'bg-amber-100 text-amber-700','PPTX'=>'bg-pink-100 text-pink-700','DOCX'=>'bg-blue-100 text-blue-700'];
@endphp
<div class="grid grid-cols-4 gap-4 mb-6">
    @foreach([['Total Files',count($files),'📁'],['Lecture Notes',1,'📚'],['Lab Manuals',1,'🔬'],['Exam',1,'📝']] as $s)
    <x-stat-card :value="$s[1]" :label="$s[0]" :symbol="$s[2]" accent="text-gray-900" />
    @endforeach
</div>

<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <div class="px-5 py-3 border-b border-gray-200"><span class="font-semibold text-gray-900 text-sm">📁 Available Files</span></div>
    <div class="divide-y divide-gray-100">
        @foreach($files as $f)
        <div class="px-5 py-3 flex items-center gap-4">
            <div class="text-2xl flex-shrink-0">{{$typeIcons[$f['type']] ?? '📄'}}</div>
            <div class="flex-1 min-w-0">
                <div class="font-semibold text-gray-900 text-sm">{{$f['title']}}</div>
                <div class="flex gap-2 items-center mt-1">
                    <span class="px-1.5 py-0.5 rounded text-xs font-semibold bg-indigo-100 text-indigo-700">{{$f['subject']}}</span>
                    <span class="px-1.5 py-0.5 rounded text-xs font-semibold {{ $typeClasses[$f['type']] ?? 'bg-gray-100 text-gray-600' }}">{{$f['type']}}</span>
                    <span class="text-xs text-gray-400">{{$f['size']}}</span>
                    <span class="text-xs text-gray-400">· {{$f['uploaded']}}</span>
                    <span class="text-xs text-gray-400">· {{$f['staff']}}</span>
                </div>
            </div>
            <a href="#" class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-semibold text-blue-600 border border-blue-200 rounded-lg hover:bg-blue-50 flex-shrink-0">⬇ Download</a>
        </div>
        @endforeach
    </div>
</div>
@endsection
