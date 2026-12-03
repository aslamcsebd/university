@extends('layouts.academic')
@section('title', 'Student Fees')
@section('heading', 'Student Fees Report')
@section('content')
@php
$students = [
    ['id'=>'STU-101','name'=>'Alice Johnson','course'=>'B.Sc CS','total'=>'$1,400','paid'=>'$1,400','balance'=>'$0',   'status'=>'Paid'],
    ['id'=>'STU-102','name'=>'Bob Smith',    'course'=>'B.Com',  'total'=>'$1,100','paid'=>'$1,100','balance'=>'$0',   'status'=>'Paid'],
    ['id'=>'STU-103','name'=>'Carol White',  'course'=>'B.Sc CS','total'=>'$1,400','paid'=>'$800', 'balance'=>'$600', 'status'=>'Partial'],
    ['id'=>'STU-104','name'=>'David Brown',  'course'=>'MBA',    'total'=>'$2,800','paid'=>'$0',   'balance'=>'$2,800','status'=>'Unpaid'],
    ['id'=>'STU-105','name'=>'Eva Green',    'course'=>'B.A Eng','total'=>'$980',  'paid'=>'$980', 'balance'=>'$0',   'status'=>'Paid'],
];
$colors = ['Paid'=>'bg-green-100 text-green-800','Partial'=>'bg-amber-100 text-amber-800','Unpaid'=>'bg-red-100 text-red-800'];
@endphp
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table>
        <thead><tr><th>ID</th><th>Student</th><th>Course</th><th>Total</th><th>Paid</th><th>Balance</th><th>Status</th></tr></thead>
        <tbody>
        @foreach($students as $s)
        <tr>
            <td class="font-bold text-blue-600">{{$s['id']}}</td>
            <td class="font-semibold">{{$s['name']}}</td>
            <td class="text-gray-500">{{$s['course']}}</td>
            <td class="font-bold">{{$s['total']}}</td>
            <td class="font-bold text-green-600">{{$s['paid']}}</td>
            <td class="font-bold text-red-500">{{$s['balance']}}</td>
            <td><span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{$colors[$s['status']]}}">{{$s['status']}}</span></td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
