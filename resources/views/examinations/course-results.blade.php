@extends('layouts.academic')
@section('title', 'Course Results')
@section('heading', 'Course Results')
@section('content')
@php
$courses = [
    ['code'=>'CS201',  'name'=>'Data Structures',     'students'=>42,'passed'=>38,'failed'=>4,'avg'=>74],
    ['code'=>'MATH202','name'=>'Calculus II',          'students'=>42,'passed'=>35,'failed'=>7,'avg'=>68],
    ['code'=>'PHY101', 'name'=>'Physics Lab',          'students'=>42,'passed'=>40,'failed'=>2,'avg'=>79],
    ['code'=>'CS301',  'name'=>'Database Systems',     'students'=>42,'passed'=>41,'failed'=>1,'avg'=>82],
    ['code'=>'CS302',  'name'=>'Software Engineering', 'students'=>42,'passed'=>36,'failed'=>6,'avg'=>71],
];
@endphp
<div class="grid grid-cols-2 gap-4">
@foreach($courses as $c)
@php $passRate=round($c['passed']/$c['students']*100); @endphp
<div class="bg-white rounded-xl border border-gray-200 p-5">
    <div class="flex items-center gap-3 mb-4">
        <div class="w-11 h-11 rounded-xl bg-indigo-50 flex items-center justify-center text-xs font-bold text-indigo-600">{{substr($c['code'],0,2)}}</div>
        <div>
            <div class="font-bold text-gray-900">{{$c['name']}}</div>
            <div class="text-xs text-gray-400">{{$c['code']}}</div>
        </div>
    </div>
    <div class="grid grid-cols-2 gap-2 mb-4">
        @foreach([['Students',$c['students'],'text-gray-900'],['Passed',$c['passed'],'text-green-600'],['Failed',$c['failed'],'text-red-500'],['Avg',$c['avg'].'%','text-blue-600']] as $stat)
        <x-stat-card :value="$stat[1]" :label="$stat[0]" :compact="true" :accent="$stat[2]" />
        @endforeach
    </div>
    <div class="flex items-center gap-2">
        <div class="flex-1 h-2 bg-gray-100 rounded-full overflow-hidden"><div class="h-full bg-blue-500 rounded-full" style="width:{{$passRate}}%"></div></div>
        <span class="text-xs font-bold text-blue-600">{{$passRate}}% pass</span>
    </div>
</div>
@endforeach
</div>
@endsection
