@extends('layouts.academic')
@section('title', 'Student Attendance')
@section('heading', 'Student Attendance Report')
@section('content')
@php
$students = [
    ['id'=>'STU-101','name'=>'Alice Johnson','course'=>'B.Sc CS','total'=>60,'present'=>55,'absent'=>5, 'pct'=>'92%','status'=>'Good'],
    ['id'=>'STU-102','name'=>'Bob Smith',    'course'=>'B.Com',  'total'=>60,'present'=>47,'absent'=>13,'pct'=>'78%','status'=>'Warning'],
    ['id'=>'STU-103','name'=>'Carol White',  'course'=>'B.Sc CS','total'=>60,'present'=>57,'absent'=>3, 'pct'=>'95%','status'=>'Good'],
    ['id'=>'STU-104','name'=>'David Brown',  'course'=>'MBA',    'total'=>60,'present'=>39,'absent'=>21,'pct'=>'65%','status'=>'Critical'],
    ['id'=>'STU-105','name'=>'Eva Green',    'course'=>'B.A Eng','total'=>60,'present'=>51,'absent'=>9, 'pct'=>'85%','status'=>'Good'],
];
$sc = ['Good'=>'bg-green-100 text-green-800','Warning'=>'bg-amber-100 text-amber-800','Critical'=>'bg-red-100 text-red-800'];
@endphp
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table>
        <thead><tr><th>ID</th><th>Student</th><th>Course</th><th>Total Days</th><th>Present</th><th>Absent</th><th>Percentage</th><th>Status</th></tr></thead>
        <tbody>
        @foreach($students as $s)
        <tr>
            <td class="font-bold text-blue-600">{{$s['id']}}</td>
            <td class="font-semibold">{{$s['name']}}</td>
            <td class="text-gray-500">{{$s['course']}}</td>
            <td class="text-center font-bold">{{$s['total']}}</td>
            <td class="text-center font-bold text-green-600">{{$s['present']}}</td>
            <td class="text-center font-bold text-red-500">{{$s['absent']}}</td>
            <td class="font-bold text-blue-600">{{$s['pct']}}</td>
            <td><span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{$sc[$s['status']]}}">{{$s['status']}}</span></td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
