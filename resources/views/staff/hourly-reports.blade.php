@extends('layouts.academic')
@section('title', 'Hourly Reports')
@section('heading', 'Hourly Reports')
@section('header-actions')
    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">⬇ Export</a>
@endsection
@section('content')
@php
$staff = [
    ['id'=>'STF-001','name'=>'Dr. Mitchell',  'assigned'=>16,'conducted'=>15,'missed'=>1,'pct'=>94],
    ['id'=>'STF-002','name'=>'Prof. Okafor',  'assigned'=>12,'conducted'=>12,'missed'=>0,'pct'=>100],
    ['id'=>'STF-003','name'=>'Dr. Nair',      'assigned'=>10,'conducted'=>8, 'missed'=>2,'pct'=>80],
    ['id'=>'STF-004','name'=>'Dr. Yusuf',     'assigned'=>14,'conducted'=>14,'missed'=>0,'pct'=>100],
    ['id'=>'STF-005','name'=>'Mr. Hargreaves','assigned'=>12,'conducted'=>9, 'missed'=>3,'pct'=>75],
];
@endphp
<div class="flex gap-2.5 mb-4">
    <input type="month" class="form-input w-44" value="2025-07">
    <select class="form-select w-48"><option>All Departments</option></select>
    <button class="btn btn-primary">Filter</button>
</div>
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table>
        <thead><tr><th>ID</th><th>Staff Name</th><th>Assigned Classes</th><th>Conducted</th><th>Missed</th><th>Completion %</th></tr></thead>
        <tbody>
        @foreach($staff as $s)
        @php $barColor=$s['pct']>=90?'bg-green-500':($s['pct']>=75?'bg-amber-400':'bg-red-500'); $textColor=$s['pct']>=90?'text-green-600':($s['pct']>=75?'text-amber-500':'text-red-500'); @endphp
        <tr>
            <td class="font-bold text-blue-600">{{$s['id']}}</td>
            <td class="font-semibold">{{$s['name']}}</td>
            <td class="text-center">{{$s['assigned']}}</td>
            <td class="text-center font-bold text-green-600">{{$s['conducted']}}</td>
            <td class="text-center font-bold text-red-500">{{$s['missed']}}</td>
            <td>
                <div class="flex items-center gap-2">
                    <div class="flex-1 h-1.5 bg-gray-100 rounded-full overflow-hidden"><div class="h-full {{$barColor}} rounded-full" style="width:{{$s['pct']}}%"></div></div>
                    <span class="text-xs font-bold {{$textColor}}">{{$s['pct']}}%</span>
                </div>
            </td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
