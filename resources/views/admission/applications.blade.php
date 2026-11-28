@extends('layouts.academic')
@section('title', 'Applications')
@section('heading', 'Applications')
@section('header-actions')
    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">+ New Application</a>
@endsection
@section('content')
@php
$apps = [
    ['id'=>'APP-001','name'=>'John Smith',   'course'=>'B.Sc Computer Science',  'date'=>'Jul 10, 2025','status'=>'Pending'],
    ['id'=>'APP-002','name'=>'Sara Ahmed',   'course'=>'B.A English Literature',  'date'=>'Jul 11, 2025','status'=>'Approved'],
    ['id'=>'APP-003','name'=>'Ravi Kumar',   'course'=>'B.Com Accounting',        'date'=>'Jul 12, 2025','status'=>'Pending'],
    ['id'=>'APP-004','name'=>'Emily Clark',  'course'=>'B.Sc Physics',            'date'=>'Jul 13, 2025','status'=>'Rejected'],
    ['id'=>'APP-005','name'=>'Omar Hassan',  'course'=>'B.E Civil Engineering',   'date'=>'Jul 14, 2025','status'=>'Approved'],
    ['id'=>'APP-006','name'=>'Priya Sharma', 'course'=>'B.Sc Mathematics',        'date'=>'Jul 15, 2025','status'=>'Pending'],
];
@endphp
<div class="grid grid-cols-4 gap-4 mb-6">
    @foreach([['Total','124','📋'],['Pending','48','⏳'],['Approved','61','✅'],['Rejected','15','❌']] as $s)
    <x-stat-card :value="$s[1]" :label="$s[0]" :symbol="$s[2]" accent="text-gray-900" />
    @endforeach
</div>
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <div class="px-5 py-3 border-b border-gray-200 flex items-center justify-between">
        <span class="font-semibold text-gray-900 text-sm">All Applications</span>
        <input placeholder="Search..." class="form-input" style="width:200px;">
    </div>
    <table>
        <thead><tr><th>App ID</th><th>Name</th><th>Course</th><th>Date</th><th>Status</th><th class="row-action-heading">Actions</th></tr></thead>
        <tbody>
        @foreach($apps as $a)
        @php $colors=['Pending'=>'bg-amber-100 text-amber-700','Approved'=>'bg-green-100 text-green-700','Rejected'=>'bg-red-100 text-red-700']; @endphp
        <tr>
            <td class="font-bold text-blue-600">{{$a['id']}}</td>
            <td class="font-semibold text-gray-900">{{$a['name']}}</td>
            <td class="text-gray-500">{{$a['course']}}</td>
            <td class="text-gray-500">{{$a['date']}}</td>
            <td><span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $colors[$a['status']] ?? 'bg-gray-100 text-gray-600' }}">{{$a['status']}}</span></td>
            <td class="row-action-cell"><x-row-action icon="view" label="View" href="#" /></td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
