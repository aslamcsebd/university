@extends('layouts.academic')
@section('title', 'Downloads')
@section('heading', 'Downloads')
@section('header-actions')
    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">+ Add Download</a>
@endsection
@section('content')
@php
$files = [
    ['id'=>'DL-001','title'=>'Academic Calendar 2025-26',   'category'=>'Academic','type'=>'PDF', 'size'=>'1.2 MB','date'=>'Jul 01, 2025'],
    ['id'=>'DL-002','title'=>'Exam Timetable Mid-Term 2025','category'=>'Exam',    'type'=>'PDF', 'size'=>'0.5 MB','date'=>'Jul 05, 2025'],
    ['id'=>'DL-003','title'=>'Fee Structure 2025-26',       'category'=>'Finance', 'type'=>'PDF', 'size'=>'0.8 MB','date'=>'Jun 20, 2025'],
    ['id'=>'DL-004','title'=>'Student Handbook',            'category'=>'General', 'type'=>'PDF', 'size'=>'3.4 MB','date'=>'Jun 01, 2025'],
    ['id'=>'DL-005','title'=>'Scholarship Application Form','category'=>'Finance', 'type'=>'DOCX','size'=>'0.3 MB','date'=>'Jul 10, 2025'],
];
@endphp
<div class="grid grid-cols-4 gap-4 mb-6">
    @foreach([['Total Files','5','📁'],['Academic','1','📚'],['Exam','1','📝'],['Finance','2','💳']] as $s)
    <x-stat-card :value="$s[1]" :label="$s[0]" :symbol="$s[2]" accent="text-gray-900" />
    @endforeach
</div>
<div class="grid grid-cols-2 gap-4">
@foreach($files as $f)
<div class="bg-white rounded-xl border border-gray-200 p-4 flex items-center gap-4">
    <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center text-2xl flex-shrink-0">📄</div>
    <div class="flex-1 min-w-0">
        <div class="font-semibold text-gray-900 text-sm">{{$f['title']}}</div>
        <div class="flex gap-2 mt-1 items-center">
            <span class="px-1.5 py-0.5 rounded-full text-xs font-semibold bg-indigo-100 text-indigo-700">{{$f['category']}}</span>
            <span class="text-xs text-gray-400">{{$f['type']}} · {{$f['size']}}</span>
        </div>
        <div class="text-xs text-gray-400 mt-0.5">{{$f['date']}}</div>
    </div>
    <a href="#" class="text-xs font-bold text-blue-600 whitespace-nowrap">⬇ Download</a>
</div>
@endforeach
</div>
@endsection
