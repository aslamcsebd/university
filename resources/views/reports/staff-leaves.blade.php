@extends('layouts.academic')
@section('title', 'Staff Leaves')
@section('heading', 'Staff Leaves Report')
@section('content')
@php
$records = [
    ['id'=>'STF-010','name'=>'Mr. Adams',  'dept'=>'CS',     'total_leaves'=>15,'used'=>3,'remaining'=>12,'this_month'=>1],
    ['id'=>'STF-011','name'=>'Ms. Rivera', 'dept'=>'Math',   'total_leaves'=>15,'used'=>7,'remaining'=>8, 'this_month'=>2],
    ['id'=>'STF-012','name'=>'Mr. Hassan', 'dept'=>'Physics','total_leaves'=>15,'used'=>0,'remaining'=>15,'this_month'=>0],
    ['id'=>'STF-013','name'=>'Mr. Kumar',  'dept'=>'Commerce','total_leaves'=>15,'used'=>5,'remaining'=>10,'this_month'=>0],
    ['id'=>'STF-014','name'=>'Ms. Patel',  'dept'=>'Arts',   'total_leaves'=>15,'used'=>12,'remaining'=>3,'this_month'=>3],
];
@endphp
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table>
        <thead><tr><th>ID</th><th>Staff Member</th><th>Department</th><th>Total Leaves</th><th>Used</th><th>Remaining</th><th>This Month</th></tr></thead>
        <tbody>
        @foreach($records as $r)
        <tr>
            <td class="font-bold text-blue-600">{{$r['id']}}</td>
            <td class="font-semibold">{{$r['name']}}</td>
            <td class="text-gray-500">{{$r['dept']}}</td>
            <td class="text-center font-bold">{{$r['total_leaves']}}</td>
            <td class="text-center font-bold text-amber-500">{{$r['used']}}</td>
            <td class="text-center font-bold text-green-600">{{$r['remaining']}}</td>
            <td class="text-center font-bold text-blue-600">{{$r['this_month']}}</td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
