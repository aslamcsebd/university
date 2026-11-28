@extends('layouts.academic')
@section('title', 'Attendances')
@section('heading', 'Attendances')
@section('header-actions')
    <span class="text-xs text-gray-400 px-2 py-1.5">Semester 1 · 2025</span>
    <a href="#" class="inline-flex items-center gap-2 px-3 py-1.5 border border-blue-500 text-blue-600 rounded-lg text-xs font-semibold hover:bg-blue-50">⬇ Export</a>
@endsection
@section('content')
@php
$subjects = [
    ['name'=>'Data Structures',     'code'=>'CS201',  'staff'=>'Dr. Mitchell',  'total'=>24,'present'=>21,'absent'=>3],
    ['name'=>'Calculus II',          'code'=>'MATH202','staff'=>'Prof. Okafor',  'total'=>20,'present'=>18,'absent'=>2],
    ['name'=>'Physics Lab',          'code'=>'PHY101', 'staff'=>'Dr. Nair',      'total'=>16,'present'=>12,'absent'=>4],
    ['name'=>'Database Systems',     'code'=>'CS301',  'staff'=>'Dr. Yusuf',     'total'=>22,'present'=>21,'absent'=>1],
    ['name'=>'Software Engineering', 'code'=>'CS302',  'staff'=>'Mr. Hargreaves','total'=>18,'present'=>14,'absent'=>4],
];
$totalPresent=array_sum(array_column($subjects,'present'));
$totalClasses=array_sum(array_column($subjects,'total'));
$overallPct=round($totalPresent/$totalClasses*100);
$atRisk=count(array_filter($subjects,fn($s)=>round($s['present']/$s['total']*100)<75));
@endphp
<div class="grid grid-cols-4 gap-4 mb-6">
    @foreach([['Overall',$overallPct.'%','✅'],['Attended',$totalPresent.' / '.$totalClasses,'📖'],['Absent',array_sum(array_column($subjects,'absent')),'❌'],['At Risk',$atRisk,'⚠']] as $s)
    <x-stat-card :value="$s[1]" :label="$s[0]" :symbol="$s[2]" accent="text-gray-900" />
    @endforeach
</div>

<div class="bg-white rounded-xl border border-gray-200 overflow-hidden mb-5">
    <div class="px-5 py-3 border-b border-gray-200"><span class="font-semibold text-gray-900 text-sm">📊 Subject-wise Attendance</span></div>
    <div class="p-5 flex flex-col gap-5">
        @foreach($subjects as $sub)
        @php $pct=round($sub['present']/$sub['total']*100); $bar=$pct>=85?'bg-green-500':($pct>=75?'bg-amber-400':'bg-red-500'); $badge=$pct>=85?'bg-green-100 text-green-700':($pct>=75?'bg-amber-100 text-amber-700':'bg-red-100 text-red-700'); $label=$pct>=85?'Good':($pct>=75?'Average':'At Risk'); @endphp
        <div>
            <div class="flex items-center justify-between mb-2">
                <div class="flex items-center gap-2">
                    <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-indigo-100 text-indigo-700">{{$sub['code']}}</span>
                    <span class="text-sm font-semibold text-gray-900">{{$sub['name']}}</span>
                    <span class="text-xs text-gray-400">{{$sub['staff']}}</span>
                </div>
                <div class="flex items-center gap-3">
                    <span class="text-xs text-gray-500">{{$sub['present']}}/{{$sub['total']}} classes</span>
                    <span class="font-bold text-sm {{ $pct>=85 ? 'text-green-600' : ($pct>=75 ? 'text-amber-500' : 'text-red-500') }}">{{$pct}}%</span>
                    <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $badge }}">{{$label}}</span>
                </div>
            </div>
            <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                <div class="h-full {{ $bar }} rounded-full transition-all" style="width:{{$pct}}%"></div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <div class="px-5 py-3 border-b border-gray-200"><span class="font-semibold text-gray-900 text-sm">📋 Summary Table</span></div>
    <table>
        <thead><tr><th>Subject</th><th>Staff</th><th class="text-center">Total</th><th class="text-center">Present</th><th class="text-center">Absent</th><th class="text-center">%</th><th>Status</th></tr></thead>
        <tbody>
        @foreach($subjects as $s)
        @php $pct=round($s['present']/$s['total']*100); $badge=$pct>=85?'bg-green-100 text-green-700':($pct>=75?'bg-amber-100 text-amber-700':'bg-red-100 text-red-700'); $label=$pct>=85?'Good':($pct>=75?'Average':'At Risk'); @endphp
        <tr>
            <td>
                <div class="font-semibold text-gray-900 text-sm">{{$s['name']}}</div>
                <div class="text-xs text-gray-400">{{$s['code']}}</div>
            </td>
            <td class="text-gray-500 text-xs">{{$s['staff']}}</td>
            <td class="text-center font-bold text-gray-900">{{$s['total']}}</td>
            <td class="text-center font-bold text-green-600">{{$s['present']}}</td>
            <td class="text-center font-bold text-red-500">{{$s['absent']}}</td>
            <td class="text-center font-bold {{ $pct>=85 ? 'text-green-600' : ($pct>=75 ? 'text-amber-500' : 'text-red-500') }}">{{$pct}}%</td>
            <td><span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $badge }}">{{$label}}</span></td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
