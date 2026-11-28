@extends('layouts.academic')
@section('title', 'Manage Leave')
@section('heading', 'Manage Leave — Students')

@section('header-actions')
    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">+ Add Leave</a>
@endsection

@section('content')
@php
$leaves = [
    ['id'=>'LV-001','name'=>'Alex Johnson','type'=>'Medical',  'from'=>'Jul 10','to'=>'Jul 12','days'=>3,'status'=>'Approved'],
    ['id'=>'LV-002','name'=>'Sara Ahmed',  'type'=>'Personal', 'from'=>'Jul 14','to'=>'Jul 14','days'=>1,'status'=>'Pending'],
    ['id'=>'LV-003','name'=>'Ravi Kumar',  'type'=>'Family',   'from'=>'Jul 16','to'=>'Jul 18','days'=>3,'status'=>'Approved'],
    ['id'=>'LV-004','name'=>'Emily Clark', 'type'=>'Medical',  'from'=>'Jul 20','to'=>'Jul 22','days'=>3,'status'=>'Rejected'],
];
@endphp
<div class="grid grid-cols-4 gap-4 mb-6">
    @foreach([['Total','10','📋'],['Approved','6','✅'],['Pending','2','⏳'],['Rejected','2','❌']] as $s)
    <x-stat-card :value="$s[1]" :label="$s[0]" :symbol="$s[2]" accent="text-gray-900" />
    @endforeach
</div>
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table>
        <thead><tr><th>ID</th><th>Student</th><th>Type</th><th>From</th><th>To</th><th>Days</th><th>Status</th><th class="row-action-heading">Actions</th></tr></thead>
        <tbody>
        @foreach($leaves as $l)
        <tr>
            <td class="px-5 py-3 font-bold text-blue-600">{{$l['id']}}</td>
            <td class="px-5 py-3 font-semibold">{{$l['name']}}</td>
            <td class="px-5 py-3 text-gray-500 text-sm">{{$l['type']}}</td>
            <td class="px-5 py-3 text-gray-500 text-sm">{{$l['from']}}</td>
            <td class="px-5 py-3 text-gray-500 text-sm">{{$l['to']}}</td>
            <td class="px-5 py-3 text-center font-bold">{{$l['days']}}</td>
            <td class="px-5 py-3">
                @if($l['status']==='Approved')
                    <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700">{{$l['status']}}</span>
                @elseif($l['status']==='Pending')
                    <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-700">{{$l['status']}}</span>
                @else
                    <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-700">{{$l['status']}}</span>
                @endif
            </td>
            <td class="row-action-cell px-5 py-3"><x-row-action icon="view" label="View" href="#" /></td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
