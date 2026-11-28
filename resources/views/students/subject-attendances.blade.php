@extends('layouts.academic')
@section('title', 'Subject Attendances')
@section('heading', 'Subject Attendances')

@section('header-actions')
    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">+ Mark Attendance</a>
@endsection

@section('content')
@php
$subjects = [
    ['code'=>'CS201','name'=>'Data Structures',     'staff'=>'Dr. Mitchell', 'total'=>24,'present'=>21,'absent'=>3,'codebg'=>'bg-indigo-50','codecolor'=>'text-indigo-600'],
    ['code'=>'MATH202','name'=>'Calculus II',        'staff'=>'Prof. Okafor', 'total'=>20,'present'=>18,'absent'=>2,'codebg'=>'bg-sky-50','codecolor'=>'text-sky-600'],
    ['code'=>'PHY101','name'=>'Physics Lab',         'staff'=>'Dr. Nair',     'total'=>16,'present'=>12,'absent'=>4,'codebg'=>'bg-emerald-50','codecolor'=>'text-emerald-600'],
    ['code'=>'CS301','name'=>'Database Systems',     'staff'=>'Dr. Yusuf',    'total'=>22,'present'=>21,'absent'=>1,'codebg'=>'bg-amber-50','codecolor'=>'text-amber-600'],
    ['code'=>'CS302','name'=>'Software Engineering', 'staff'=>'Mr. Hargreaves','total'=>18,'present'=>14,'absent'=>4,'codebg'=>'bg-purple-50','codecolor'=>'text-purple-600'],
];
@endphp
<div class="grid grid-cols-3 gap-4 mb-6">
    @foreach([['Total Classes','100','📖'],['Total Present','86','✅'],['Total Absent','14','❌']] as $s)
    <x-stat-card :value="$s[1]" :label="$s[0]" :symbol="$s[2]" accent="text-gray-900" />
    @endforeach
</div>
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table>
        <thead><tr><th>Code</th><th>Subject</th><th>Staff</th><th>Total</th><th>Present</th><th>Absent</th><th>%</th><th>Status</th></tr></thead>
        <tbody>
        @foreach($subjects as $s)
        @php $pct = round($s['present']/$s['total']*100); $c=$pct>=85?'#10b981':($pct>=75?'#f59e0b':'#ef4444'); @endphp
        <tr>
            <td class="px-5 py-3"><span class="px-2 py-0.5 rounded text-xs font-bold {{ $s['codebg'] }} {{ $s['codecolor'] }}">{{$s['code']}}</span></td>
            <td class="px-5 py-3 font-semibold">{{$s['name']}}</td>
            <td class="px-5 py-3 text-gray-500 text-sm">{{$s['staff']}}</td>
            <td class="px-5 py-3 text-center">{{$s['total']}}</td>
            <td class="px-5 py-3 text-center font-bold text-emerald-600">{{$s['present']}}</td>
            <td class="px-5 py-3 text-center font-bold text-red-500">{{$s['absent']}}</td>
            <td class="px-5 py-3 font-extrabold" style="color:{{$c}};">{{$pct}}%</td>
            <td class="px-5 py-3">
                @if($pct>=75)
                    <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700">OK</span>
                @else
                    <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-700">At Risk</span>
                @endif
            </td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
