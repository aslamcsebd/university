@extends('layouts.academic')
@section('title', 'Transfer Out')
@section('heading', 'Transfer Out')
@section('header-actions')
    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">+ New Transfer Out</a>
@endsection
@section('content')
@php
$transfers = [
    ['id'=>'TRF-OUT-001','name'=>'James Wilson', 'to'=>'Metro University','course'=>'B.Sc CS',    'date'=>'Jun 20, 2025','status'=>'Approved'],
    ['id'=>'TRF-OUT-002','name'=>'Fatima Noor',  'to'=>'National College','course'=>'B.A English','date'=>'Jun 25, 2025','status'=>'Pending'],
    ['id'=>'TRF-OUT-003','name'=>'Carlos Rivera', 'to'=>'Tech Academy',   'course'=>'B.E Mech',   'date'=>'Jul 02, 2025','status'=>'Approved'],
];
@endphp
<div class="grid grid-cols-3 gap-4 mb-6">
    @foreach([['Total Transfers Out','3','📤'],['Approved','2','✅'],['Pending','1','⏳']] as $s)
    <x-stat-card :value="$s[1]" :label="$s[0]" :symbol="$s[2]" accent="text-gray-900" />
    @endforeach
</div>
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table>
        <thead><tr><th>ID</th><th>Student Name</th><th>To Institution</th><th>Course</th><th>Date</th><th>Status</th><th class="row-action-heading">Actions</th></tr></thead>
        <tbody>
        @foreach($transfers as $t)
        <tr>
            <td class="font-bold text-purple-600">{{$t['id']}}</td>
            <td class="font-semibold text-gray-900">{{$t['name']}}</td>
            <td class="text-gray-500">{{$t['to']}}</td>
            <td class="text-gray-500">{{$t['course']}}</td>
            <td class="text-gray-500">{{$t['date']}}</td>
            <td><span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $t['status']==='Approved' ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700' }}">{{$t['status']}}</span></td>
            <td class="row-action-cell"><x-row-action icon="view" label="View" href="#" /></td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
