@extends('layouts.academic')
@section('title', 'Faculties')
@section('heading', 'Faculties')
@section('header-actions')
    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">+ Add Faculty</a>
@endsection
@section('content')
@php
$faculties = [
    ['id'=>'FAC-001','name'=>'Faculty of Science',       'dean'=>'Prof. Anderson','depts'=>4,'programs'=>12,'students'=>820],
    ['id'=>'FAC-002','name'=>'Faculty of Arts',          'dean'=>'Prof. Williams','depts'=>3,'programs'=>8, 'students'=>540],
    ['id'=>'FAC-003','name'=>'Faculty of Engineering',   'dean'=>'Prof. Chen',    'depts'=>5,'programs'=>15,'students'=>1200],
    ['id'=>'FAC-004','name'=>'Faculty of Commerce',      'dean'=>'Prof. Okafor',  'depts'=>3,'programs'=>9, 'students'=>680],
    ['id'=>'FAC-005','name'=>'Faculty of Social Science','dean'=>'Prof. Nair',    'depts'=>4,'programs'=>10,'students'=>460],
];
@endphp
<div class="grid grid-cols-3 gap-4 mb-6">
    @foreach([['Total Faculties','5','🏛'],['Total Programs','54','📚'],['Total Students','3,700','🧑‍🎓']] as $s)
    <x-stat-card :value="$s[1]" :label="$s[0]" :symbol="$s[2]" accent="text-gray-900" />
    @endforeach
</div>
<div class="grid grid-cols-2 gap-4">
@foreach($faculties as $f)
<div class="bg-white rounded-xl border border-gray-200 p-5">
    <div class="flex items-center gap-3 mb-4">
        <div class="w-11 h-11 rounded-xl bg-blue-50 flex items-center justify-center text-xl">🏛</div>
        <div>
            <div class="font-bold text-gray-900">{{$f['name']}}</div>
            <div class="text-xs text-gray-400">{{$f['id']}}</div>
        </div>
    </div>
    <div class="grid grid-cols-3 gap-2 mb-4">
        @foreach([['Departments',$f['depts']],['Programs',$f['programs']],['Students',$f['students']]] as $stat)
        <x-stat-card :value="$stat[1]" :label="$stat[0]" :compact="true" />
        @endforeach
    </div>
    <div class="text-sm text-gray-500">Dean: <span class="font-semibold text-gray-900">{{$f['dean']}}</span></div>
    <div class="flex gap-4 mt-3">
        <a href="#" class="text-xs text-blue-600 font-semibold">Edit</a>
        <a href="#" class="text-xs text-red-500 font-semibold">Delete</a>
    </div>
</div>
@endforeach
</div>
@endsection
