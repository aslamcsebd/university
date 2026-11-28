@extends('layouts.academic')
@section('title', 'Manage Leave')
@section('heading', 'Manage Leave — Staff')
@section('header-actions')
    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">⬇ Export</a>
@endsection
@section('content')
@php
$leaves = [
    ['id'=>'LV-S01','name'=>'Dr. Mitchell',  'type'=>'Conference','from'=>'Jul 20','to'=>'Jul 22','days'=>3,'status'=>'Pending'],
    ['id'=>'LV-S02','name'=>'Prof. Okafor',  'type'=>'Medical',   'from'=>'Jul 14','to'=>'Jul 15','days'=>2,'status'=>'Approved'],
    ['id'=>'LV-S03','name'=>'Dr. Nair',      'type'=>'Personal',  'from'=>'Jul 18','to'=>'Jul 18','days'=>1,'status'=>'Approved'],
    ['id'=>'LV-S04','name'=>'Mr. Hargreaves','type'=>'Medical',   'from'=>'Jul 10','to'=>'Jul 12','days'=>3,'status'=>'Rejected'],
];
@endphp
<div class="grid grid-cols-4 gap-4 mb-6">
    <x-stat-card value="4" label="Total" symbol="📋" accent="text-gray-900" />
    <x-stat-card value="2" label="Approved" symbol="✅" accent="text-gray-900" />
    <x-stat-card value="1" label="Pending" symbol="⏳" accent="text-gray-900" />
    <x-stat-card value="1" label="Rejected" symbol="❌" accent="text-gray-900" />
</div>
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table>
        <thead><tr><th>ID</th><th>Staff</th><th>Type</th><th>From</th><th>To</th><th>Days</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
        @foreach($leaves as $l)
        @php $colors=['Approved'=>'bg-green-100 text-green-800','Pending'=>'bg-amber-100 text-amber-800','Rejected'=>'bg-red-100 text-red-800']; $c=$colors[$l['status']]; @endphp
        <tr>
            <td class="font-bold text-blue-600">{{$l['id']}}</td>
            <td class="font-semibold">{{$l['name']}}</td>
            <td class="text-gray-500">{{$l['type']}}</td>
            <td class="text-gray-500">{{$l['from']}}</td>
            <td class="text-gray-500">{{$l['to']}}</td>
            <td class="text-center font-bold">{{$l['days']}}</td>
            <td><span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{$c}}">{{$l['status']}}</span></td>
            <td class="flex gap-1.5">
                @if($l['status']==='Pending')
                <a href="#" class="text-xs text-green-600 font-bold hover:underline">✅ Approve</a>
                <a href="#" class="text-xs text-red-500 font-bold hover:underline">❌ Reject</a>
                @else
                <a href="#" class="text-xs text-blue-600 font-semibold hover:underline">View</a>
                @endif
            </td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
