@extends('layouts.academic')
@section('title', 'Salary Paid')
@section('heading', 'Salary Paid Report')
@section('content')
@php
$records = [
    ['id'=>'STF-010','name'=>'Mr. Adams',  'dept'=>'CS',      'designation'=>'Professor',  'salary'=>'$4,500','paid'=>'$4,500','month'=>'January 2024','status'=>'Paid'],
    ['id'=>'STF-011','name'=>'Ms. Rivera', 'dept'=>'Math',    'designation'=>'Lecturer',   'salary'=>'$3,200','paid'=>'$3,200','month'=>'January 2024','status'=>'Paid'],
    ['id'=>'STF-012','name'=>'Mr. Hassan', 'dept'=>'Physics', 'designation'=>'Lecturer',   'salary'=>'$3,200','paid'=>'$0',   'month'=>'January 2024','status'=>'Pending'],
    ['id'=>'STF-013','name'=>'Mr. Kumar',  'dept'=>'Commerce','designation'=>'Asst. Prof', 'salary'=>'$3,800','paid'=>'$3,800','month'=>'January 2024','status'=>'Paid'],
    ['id'=>'STF-014','name'=>'Ms. Patel',  'dept'=>'Arts',    'designation'=>'Lecturer',   'salary'=>'$3,000','paid'=>'$3,000','month'=>'January 2024','status'=>'Paid'],
];
@endphp
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table>
        <thead><tr><th>ID</th><th>Staff Member</th><th>Department</th><th>Designation</th><th>Salary</th><th>Paid</th><th>Month</th><th>Status</th></tr></thead>
        <tbody>
        @foreach($records as $r)
        <tr>
            <td class="font-bold text-blue-600">{{$r['id']}}</td>
            <td class="font-semibold">{{$r['name']}}</td>
            <td class="text-gray-500">{{$r['dept']}}</td>
            <td class="text-gray-500">{{$r['designation']}}</td>
            <td class="font-bold">{{$r['salary']}}</td>
            <td class="font-bold text-green-600">{{$r['paid']}}</td>
            <td class="text-gray-500 text-xs">{{$r['month']}}</td>
            <td><span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $r['status']==='Paid' ? 'bg-green-100 text-green-800' : 'bg-amber-100 text-amber-800' }}">{{$r['status']}}</span></td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
