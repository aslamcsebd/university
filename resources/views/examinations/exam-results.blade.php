@extends('layouts.academic')
@section('title', 'Exam Results')
@section('heading', 'Exam Results')
@section('header-actions')
    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">⬇ Export Results</a>
@endsection
@section('content')
@php
$results = [
    ['id'=>'STU-001','name'=>'Alex Johnson', 'total'=>394,'pct'=>79,'grade'=>'B+','status'=>'Pass','rank'=>3],
    ['id'=>'STU-002','name'=>'Sara Ahmed',   'total'=>435,'pct'=>87,'grade'=>'A', 'status'=>'Pass','rank'=>2],
    ['id'=>'STU-003','name'=>'Ravi Kumar',   'total'=>339,'pct'=>68,'grade'=>'B', 'status'=>'Pass','rank'=>4],
    ['id'=>'STU-004','name'=>'Emily Clark',  'total'=>448,'pct'=>90,'grade'=>'A+','status'=>'Pass','rank'=>1],
    ['id'=>'STU-005','name'=>'Omar Hassan',  'total'=>300,'pct'=>60,'grade'=>'C', 'status'=>'Pass','rank'=>5],
    ['id'=>'STU-006','name'=>'Priya Sharma', 'total'=>220,'pct'=>44,'grade'=>'F', 'status'=>'Fail','rank'=>6],
];
@endphp
<div class="grid grid-cols-4 gap-4 mb-6">
    @foreach([['Total Students','6','🧑‍🎓'],['Passed','5','✅'],['Failed','1','❌'],['Pass Rate','83%','📊']] as $s)
    <x-stat-card :value="$s[1]" :label="$s[0]" :symbol="$s[2]" accent="text-gray-900" />
    @endforeach
</div>
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table>
        <thead><tr><th>Rank</th><th>Student</th><th>Total (500)</th><th>Percentage</th><th>Grade</th><th>Status</th><th class="row-action-heading">Actions</th></tr></thead>
        <tbody>
        @foreach(collect($results)->sortBy('rank') as $r)
        @php $pass=$r['status']==='Pass'; @endphp
        <tr>
            <td class="text-center font-bold text-xl {{ $r['rank']<=3 ? 'text-amber-500' : 'text-gray-400' }}">{{$r['rank']<=3?['🥇','🥈','🥉'][$r['rank']-1]:$r['rank']}}</td>
            <td><div class="font-semibold text-gray-900">{{$r['name']}}</div><div class="text-xs text-gray-400">{{$r['id']}}</div></td>
            <td class="text-center font-bold text-gray-900">{{$r['total']}}</td>
            <td>
                <div class="flex items-center gap-2">
                    <div class="flex-1 h-1.5 bg-gray-100 rounded-full overflow-hidden"><div class="h-full {{ $pass ? 'bg-green-500' : 'bg-red-500' }} rounded-full" style="width:{{$r['pct']}}%"></div></div>
                    <span class="text-xs font-bold {{ $pass ? 'text-green-600' : 'text-red-500' }} w-9">{{$r['pct']}}%</span>
                </div>
            </td>
            <td class="text-center"><span class="px-2 py-0.5 rounded-full text-xs font-bold {{ $pass ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">{{$r['grade']}}</span></td>
            <td><span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $pass ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">{{$r['status']}}</span></td>
            <td class="row-action-cell"><x-row-action icon="view" label="View" href="#" /></td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
