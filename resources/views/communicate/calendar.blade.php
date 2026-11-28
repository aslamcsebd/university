@extends('layouts.academic')
@section('title', 'Calendar')
@section('heading', 'Calendar')
@section('content')
@php
$events = [
    ['date'=>'Feb 10','title'=>'Annual Sports Day',   'type'=>'Sports',   'color'=>'#6366f1'],
    ['date'=>'Feb 15','title'=>'Science Exhibition',  'type'=>'Academic', 'color'=>'#10b981'],
    ['date'=>'Mar 01','title'=>'Alumni Meet',         'type'=>'Social',   'color'=>'#f59e0b'],
    ['date'=>'Mar 15','title'=>'Graduation Ceremony', 'type'=>'Academic', 'color'=>'#10b981'],
    ['date'=>'Mar 20','title'=>'Semester Exams Begin','type'=>'Exam',     'color'=>'#ef4444'],
    ['date'=>'Apr 05','title'=>'Results Published',   'type'=>'Academic', 'color'=>'#10b981'],
];
@endphp
<div class="bg-white rounded-xl border border-gray-200 p-6">
    <p class="font-bold text-gray-900 mb-4">Upcoming Events</p>
    <div class="flex flex-col gap-3">
        @foreach($events as $e)
        <div class="flex items-center gap-4 px-4 py-3 bg-gray-50 rounded-lg border-l-4" style="border-left-color:{{$e['color']}}">
            <div class="min-w-[60px] font-bold text-sm" style="color:{{$e['color']}}">{{$e['date']}}</div>
            <div>
                <div class="font-semibold text-sm text-gray-900">{{$e['title']}}</div>
                <div class="text-xs text-gray-400 mt-0.5">{{$e['type']}}</div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
