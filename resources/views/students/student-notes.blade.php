@extends('layouts.academic')
@section('title', 'Student Notes')
@section('heading', 'Student Notes')

@section('header-actions')
    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">+ Add Note</a>
@endsection

@section('content')
@php
$notes = [
    ['student'=>'Alex Johnson','id'=>'STU-001','note'=>'Excellent performance in mid-term. Recommended for scholarship.','by'=>'Dr. Mitchell','date'=>'Jul 10, 2025','type'=>'Academic','color'=>'text-indigo-600','bg'=>'bg-indigo-50'],
    ['student'=>'Sara Ahmed',  'id'=>'STU-002','note'=>'Missed 3 consecutive classes. Parents to be notified.','by'=>'Prof. Okafor','date'=>'Jul 11, 2025','type'=>'Attendance','color'=>'text-red-600','bg'=>'bg-red-50'],
    ['student'=>'Ravi Kumar',  'id'=>'STU-003','note'=>'Submitted outstanding project on database design.','by'=>'Dr. Yusuf','date'=>'Jul 12, 2025','type'=>'Academic','color'=>'text-emerald-600','bg'=>'bg-emerald-50'],
    ['student'=>'Emily Clark', 'id'=>'STU-004','note'=>'Requested counseling session. Follow up required.','by'=>'Admin','date'=>'Jul 13, 2025','type'=>'Welfare','color'=>'text-amber-600','bg'=>'bg-amber-50'],
];
@endphp
<div class="flex flex-col gap-4">
@foreach($notes as $n)
<div class="bg-white rounded-xl border border-gray-200 p-5">
    <div class="flex items-start justify-between gap-3">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-lg {{ $n['bg'] }} flex items-center justify-center text-sm font-bold {{ $n['color'] }} shrink-0">{{substr($n['student'],0,2)}}</div>
            <div>
                <div class="text-sm font-bold text-slate-800">{{$n['student']}} <span class="text-xs text-slate-400 font-normal">{{$n['id']}}</span></div>
                <div class="text-sm text-slate-600 mt-1">{{$n['note']}}</div>
                <div class="text-xs text-slate-400 mt-1.5">By {{$n['by']}} · {{$n['date']}}</div>
            </div>
        </div>
        <span class="px-2 py-0.5 rounded-full text-xs font-medium whitespace-nowrap {{ $n['bg'] }} {{ $n['color'] }}">{{$n['type']}}</span>
    </div>
</div>
@endforeach
</div>
@endsection
