@extends('layouts.academic')
@section('title', 'Programs')
@section('heading', 'Programs')
@section('header-actions')
    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">+ Add Program</a>
@endsection
@section('content')
@php
$programs = [
    ['id'=>'PRG-001','name'=>'B.Sc Computer Science','faculty'=>'Faculty of Science',    'duration'=>'3 Years','credits'=>120,'students'=>312,'status'=>'Active'],
    ['id'=>'PRG-002','name'=>'B.A English Literature','faculty'=>'Faculty of Arts',      'duration'=>'3 Years','credits'=>100,'students'=>180,'status'=>'Active'],
    ['id'=>'PRG-003','name'=>'B.E Civil Engineering', 'faculty'=>'Faculty of Engineering','duration'=>'4 Years','credits'=>160,'students'=>420,'status'=>'Active'],
    ['id'=>'PRG-004','name'=>'B.Com Accounting',      'faculty'=>'Faculty of Commerce',   'duration'=>'3 Years','credits'=>110,'students'=>240,'status'=>'Active'],
    ['id'=>'PRG-005','name'=>'B.Sc Mathematics',      'faculty'=>'Faculty of Science',    'duration'=>'3 Years','credits'=>120,'students'=>145,'status'=>'Inactive'],
];
@endphp
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <div class="px-5 py-3 border-b border-gray-200 flex gap-3">
        <input placeholder="Search programs..." class="form-input" style="max-width:260px;">
        <select class="form-select" style="width:200px;"><option>All Faculties</option></select>
    </div>
    <table>
        <thead><tr><th>ID</th><th>Program Name</th><th>Faculty</th><th>Duration</th><th>Credits</th><th>Students</th><th>Status</th><th class="row-action-heading">Actions</th></tr></thead>
        <tbody>
        @foreach($programs as $p)
        <tr>
            <td class="font-bold text-blue-600">{{$p['id']}}</td>
            <td class="font-semibold text-gray-900">{{$p['name']}}</td>
            <td class="text-gray-500 text-xs">{{$p['faculty']}}</td>
            <td class="text-gray-500">{{$p['duration']}}</td>
            <td class="text-center font-bold text-gray-900">{{$p['credits']}}</td>
            <td class="text-center font-bold text-gray-900">{{$p['students']}}</td>
            <td><span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $p['status']==='Active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">{{$p['status']}}</span></td>
            <td class="row-action-cell"><div class="row-actions"><x-row-action icon="edit" label="Edit" href="#" /><x-row-action icon="delete" label="Delete" href="#" /></div></td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
