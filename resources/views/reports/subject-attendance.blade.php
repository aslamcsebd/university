@extends('layouts.academic')
@section('title', 'Subject Attendance')
@section('heading', 'Subject Attendance Report')
@section('content')
@php
$subjects = [
    ['code'=>'CS301','name'=>'Data Structures',    'teacher'=>'Mr. Adams',  'classes'=>20,'avg_attendance'=>'88%','below_75'=>3],
    ['code'=>'CS302','name'=>'Algorithms',          'teacher'=>'Ms. Rivera', 'classes'=>18,'avg_attendance'=>'82%','below_75'=>5],
    ['code'=>'CS303','name'=>'Database Systems',    'teacher'=>'Mr. Hassan', 'classes'=>22,'avg_attendance'=>'91%','below_75'=>1],
    ['code'=>'CS304','name'=>'Operating Systems',   'teacher'=>'Ms. Patel',  'classes'=>20,'avg_attendance'=>'75%','below_75'=>8],
    ['code'=>'CS305','name'=>'Computer Networks',   'teacher'=>'Mr. Kumar',  'classes'=>16,'avg_attendance'=>'94%','below_75'=>0],
];
@endphp
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table>
        <thead><tr><th>Code</th><th>Subject</th><th>Teacher</th><th>Classes Held</th><th>Avg Attendance</th><th>Below 75%</th></tr></thead>
        <tbody>
        @foreach($subjects as $s)
        <tr>
            <td class="font-bold text-blue-600">{{$s['code']}}</td>
            <td class="font-semibold">{{$s['name']}}</td>
            <td class="text-gray-500">{{$s['teacher']}}</td>
            <td class="text-center font-bold">{{$s['classes']}}</td>
            <td class="font-bold text-green-600">{{$s['avg_attendance']}}</td>
            <td class="text-center font-bold {{ $s['below_75']>0 ? 'text-red-500' : 'text-green-600' }}">{{$s['below_75']}}</td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
