@extends('layouts.academic')
@section('title', 'Notices')
@section('heading', 'Notices')
@section('header-actions')
    <span class="text-xs text-gray-400 px-2 py-1.5">Semester 1 · 2025</span>
@endsection
@section('content')
@php
$notices = [
    ['id'=>'NOT-001','title'=>'Mid-Term Exam Schedule Released',    'category'=>'Exam',     'date'=>'Jul 10, 2025','priority'=>'High',  'read'=>false,'body'=>'The mid-term examination schedule for Semester 1, 2025 has been released. All students must carry their student ID cards during exams.'],
    ['id'=>'NOT-002','title'=>'Library Book Return Deadline',        'category'=>'Library',  'date'=>'Jul 12, 2025','priority'=>'High',  'read'=>false,'body'=>'All borrowed books must be returned to the library by July 20, 2025. A fine of $5 per day applies after the due date.'],
    ['id'=>'NOT-003','title'=>'Semester Fee Payment Reminder',       'category'=>'Finance',  'date'=>'Jul 08, 2025','priority'=>'High',  'read'=>true, 'body'=>'Semester fees are due by July 31, 2025. Clear your dues to avoid late payment penalties.'],
    ['id'=>'NOT-004','title'=>'Campus Sports Day Registration Open', 'category'=>'Event',    'date'=>'Jul 07, 2025','priority'=>'Normal','read'=>true, 'body'=>'Registration for the Annual Campus Sports Day is now open. Registration closes July 25, 2025.'],
    ['id'=>'NOT-005','title'=>'New Lab Equipment Available',         'category'=>'Academic', 'date'=>'Jul 05, 2025','priority'=>'Normal','read'=>true, 'body'=>'Physics and CS labs have been equipped with new tools. Lab timings remain unchanged.'],
    ['id'=>'NOT-006','title'=>'Holiday Notice — Independence Day',   'category'=>'Holiday',  'date'=>'Jul 03, 2025','priority'=>'Normal','read'=>true, 'body'=>'The university will remain closed on August 14, 2025. Regular schedule resumes August 15.'],
    ['id'=>'NOT-007','title'=>'Guest Lecture: AI in Healthcare',     'category'=>'Event',    'date'=>'Jul 01, 2025','priority'=>'Normal','read'=>true, 'body'=>'Guest lecture on "AI in Healthcare" on July 18, 2025 at 2:00 PM in Lecture Hall A. Open to all students.'],
    ['id'=>'NOT-008','title'=>'Timetable Change — Thursday Classes', 'category'=>'Academic', 'date'=>'Jun 28, 2025','priority'=>'Normal','read'=>true, 'body'=>'CS301 Thursday classes moved from 11:00 AM to 2:00 PM effective July 10, 2025.'],
];
$catClasses=['Exam'=>'bg-red-100 text-red-700','Library'=>'bg-amber-100 text-amber-700','Finance'=>'bg-indigo-100 text-indigo-700','Event'=>'bg-green-100 text-green-700','Academic'=>'bg-sky-100 text-sky-700','Holiday'=>'bg-purple-100 text-purple-700'];
$unread=count(array_filter($notices,fn($n)=>!$n['read']));
$high=count(array_filter($notices,fn($n)=>$n['priority']==='High'));
@endphp
<div class="grid grid-cols-4 gap-4 mb-6">
    @foreach([['Total',count($notices),'📢'],['Unread',$unread,'🔴'],['High Priority',$high,'⚠'],['Categories',count($catClasses),'🗂']] as $s)
    <x-stat-card :value="$s[1]" :label="$s[0]" :symbol="$s[2]" accent="text-gray-900" />
    @endforeach
</div>

<div class="flex flex-col gap-3">
    @foreach($notices as $n)
    <div class="bg-white rounded-xl border border-gray-200 p-5 {{ !$n['read'] ? 'border-l-4 border-l-blue-500' : '' }}">
        <div class="flex items-start justify-between gap-4">
            <div class="flex-1">
                <div class="flex items-center gap-2 mb-1">
                    <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $catClasses[$n['category']] ?? 'bg-gray-100 text-gray-600' }}">{{$n['category']}}</span>
                    @if($n['priority']==='High')<span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-red-100 text-red-700">🔴 High</span>@endif
                    @if(!$n['read'])<span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">New</span>@endif
                </div>
                <h3 class="font-bold text-gray-900 text-sm">{{$n['title']}}</h3>
                <p class="text-xs text-gray-500 mt-1 leading-relaxed">{{$n['body']}}</p>
            </div>
            <div class="text-xs text-gray-400 whitespace-nowrap flex-shrink-0">{{$n['date']}}</div>
        </div>
    </div>
    @endforeach
</div>
@endsection
