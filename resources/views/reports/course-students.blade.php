@extends('layouts.academic')
@section('title', 'Course Students')
@section('heading', 'Course Students Report')
@section('content')
@php
$courses = [
    ['code'=>'CS101','name'=>'B.Sc Computer Science','dept'=>'CS',     'enrolled'=>42,'active'=>40,'graduated'=>0, 'dropped'=>2],
    ['code'=>'COM101','name'=>'B.Com',               'dept'=>'Commerce','enrolled'=>38,'active'=>36,'graduated'=>0, 'dropped'=>2],
    ['code'=>'MBA101','name'=>'MBA',                  'dept'=>'Business','enrolled'=>25,'active'=>24,'graduated'=>0, 'dropped'=>1],
    ['code'=>'ENG101','name'=>'B.A English',          'dept'=>'Arts',    'enrolled'=>30,'active'=>28,'graduated'=>0, 'dropped'=>2],
    ['code'=>'CS201','name'=>'M.Sc Computer Science', 'dept'=>'CS',     'enrolled'=>18,'active'=>18,'graduated'=>0, 'dropped'=>0],
];
@endphp
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table>
        <thead><tr><th>Code</th><th>Course</th><th>Department</th><th>Enrolled</th><th>Active</th><th>Graduated</th><th>Dropped</th></tr></thead>
        <tbody>
        @foreach($courses as $c)
        <tr>
            <td class="font-bold text-blue-600">{{$c['code']}}</td>
            <td class="font-semibold">{{$c['name']}}</td>
            <td class="text-gray-500">{{$c['dept']}}</td>
            <td class="text-center font-bold">{{$c['enrolled']}}</td>
            <td class="text-center font-bold text-green-600">{{$c['active']}}</td>
            <td class="text-center font-bold text-blue-600">{{$c['graduated']}}</td>
            <td class="text-center font-bold text-red-500">{{$c['dropped']}}</td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
