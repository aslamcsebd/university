@extends('layouts.academic')
@section('title', 'Teacher Routines')
@section('heading', 'Teacher Routines')
@section('content')
@php
$teachers = [
    ['name'=>'Dr. Mitchell','dept'=>'CS',  'classes'=>8,'color'=>'#6366f1','bg'=>'#eef2ff'],
    ['name'=>'Prof. Okafor','dept'=>'Math','classes'=>6,'color'=>'#0ea5e9','bg'=>'#e0f2fe'],
    ['name'=>'Dr. Nair',    'dept'=>'Phys','classes'=>5,'color'=>'#10b981','bg'=>'#d1fae5'],
];
$days = ['Mon','Tue','Wed','Thu','Fri'];
$routines = [
    'Dr. Mitchell' => ['Mon'=>[['09:00','CS201','Room 101'],['14:00','CS301','Room 102']],'Wed'=>[['09:00','CS201','Room 101']],'Fri'=>[['10:00','CS302','Room 103']]],
    'Prof. Okafor' => ['Tue'=>[['10:00','MATH202','Hall B']],'Thu'=>[['14:00','MATH202','Hall B']]],
    'Dr. Nair'     => ['Wed'=>[['14:00','PHY101','Lab 1']],'Fri'=>[['14:00','PHY101','Lab 1']]],
];
@endphp
<div class="flex gap-3 mb-5">
    <select class="form-select" style="width:220px;"><option>All Teachers</option>@foreach($teachers as $t)<option>{{$t['name']}}</option>@endforeach</select>
    <select class="form-select" style="width:160px;"><option>This Week</option></select>
</div>
@foreach($teachers as $t)
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden mb-4">
    <div class="px-5 py-3 border-b border-gray-100 flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl flex items-center justify-center text-sm font-bold" style="background:{{$t['bg']}};color:{{$t['color']}}">{{substr($t['name'],3,2)}}</div>
        <div>
            <div class="font-bold text-gray-900 text-sm">{{$t['name']}}</div>
            <div class="text-xs text-gray-400">{{$t['dept']}} · {{$t['classes']}} classes/week</div>
        </div>
    </div>
    <div class="grid grid-cols-5 gap-2 p-4">
        @foreach($days as $d)
        <div>
            <div class="text-xs font-bold text-gray-400 text-center mb-2">{{$d}}</div>
            @if(isset($routines[$t['name']][$d]))
                @foreach($routines[$t['name']][$d] as $cls)
                <div class="rounded-lg p-2 mb-1 border-l-2" style="background:{{$t['bg']}};border-left-color:{{$t['color']}}">
                    <div class="text-xs font-bold" style="color:{{$t['color']}}">{{$cls[0]}}</div>
                    <div class="text-xs font-semibold text-gray-800">{{$cls[1]}}</div>
                    <div class="text-xs text-gray-400">{{$cls[2]}}</div>
                </div>
                @endforeach
            @else
            <div class="h-14 bg-gray-50 rounded-lg border border-dashed border-gray-200"></div>
            @endif
        </div>
        @endforeach
    </div>
</div>
@endforeach
@endsection
