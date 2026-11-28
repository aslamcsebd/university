@extends('layouts.academic')
@section('title', 'My Leaves')
@section('heading', 'My Leaves')
@section('content')
@php
$leaves = [
    ['id'=>'LV-001','type'=>'Medical',  'from'=>'Jun 10','to'=>'Jun 12','days'=>3,'status'=>'Approved','reason'=>'Fever and rest'],
    ['id'=>'LV-002','type'=>'Personal', 'from'=>'Jun 25','to'=>'Jun 25','days'=>1,'status'=>'Approved','reason'=>'Personal work'],
    ['id'=>'LV-003','type'=>'Conference','from'=>'Jul 20','to'=>'Jul 22','days'=>3,'status'=>'Pending', 'reason'=>'IEEE Conference'],
    ['id'=>'LV-004','type'=>'Medical',  'from'=>'Aug 05','to'=>'Aug 06','days'=>2,'status'=>'Pending', 'reason'=>'Dental surgery'],
];
@endphp
<div class="grid grid-cols-4 gap-4 mb-6">
    <x-stat-card value="4" label="Total Applied" symbol="📋" accent="text-gray-900" />
    <x-stat-card value="2" label="Approved" symbol="✅" accent="text-gray-900" />
    <x-stat-card value="2" label="Pending" symbol="⏳" accent="text-gray-900" />
    <x-stat-card value="9" label="Days Used" symbol="📅" accent="text-gray-900" />
</div>
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table>
        <thead><tr><th>ID</th><th>Type</th><th>From</th><th>To</th><th>Days</th><th>Reason</th><th>Status</th><th class="row-action-heading">Actions</th></tr></thead>
        <tbody>
        @foreach($leaves as $l)
        @php $colors=['Approved'=>'bg-green-100 text-green-800','Pending'=>'bg-amber-100 text-amber-800','Rejected'=>'bg-red-100 text-red-800']; $c=$colors[$l['status']]; @endphp
        <tr>
            <td class="font-bold text-blue-600">{{$l['id']}}</td>
            <td class="text-gray-500">{{$l['type']}}</td>
            <td class="text-gray-500">{{$l['from']}}</td>
            <td class="text-gray-500">{{$l['to']}}</td>
            <td class="text-center font-bold">{{$l['days']}}</td>
            <td class="text-gray-500 text-xs">{{$l['reason']}}</td>
            <td><span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{$c}}">{{$l['status']}}</span></td>
            <td class="row-action-cell">@if($l['status']==='Pending')<x-row-action icon="reject" label="Cancel" show-label href="#" />@else<span class="text-xs text-gray-400">—</span>@endif</td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
