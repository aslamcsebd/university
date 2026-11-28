@extends('layouts.academic')
@section('title', 'Roles & Permissions')
@section('heading', 'Roles & Permissions')
@section('header-actions')
    <button onclick="openModal('modal-add-role')" class="btn btn-primary">+ Add Role</button>
@endsection
@section('content')
@php
$roles = [
    ['id'=>1,'name'=>'Super Admin','users'=>1,  'desc'=>'Full system access'],
    ['id'=>2,'name'=>'Admin',      'users'=>3,  'desc'=>'Manage all modules'],
    ['id'=>3,'name'=>'Teacher',    'users'=>24, 'desc'=>'Academic & class management'],
    ['id'=>4,'name'=>'Accountant', 'users'=>2,  'desc'=>'Finance & fees management'],
    ['id'=>5,'name'=>'Librarian',  'users'=>1,  'desc'=>'Library management'],
    ['id'=>6,'name'=>'Student',    'users'=>153,'desc'=>'Student panel only'],
];
@endphp
<div class="grid grid-cols-3 gap-4 mb-6">
    @foreach($roles as $r)
    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <div class="flex items-center justify-between mb-2">
            <span class="font-bold text-gray-900">{{$r['name']}}</span>
            <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">{{$r['users']}} users</span>
        </div>
        <p class="text-xs text-gray-500 mb-3">{{$r['desc']}}</p>
        <div class="flex gap-3"><a href="#" class="text-xs text-blue-600 font-semibold">Edit Permissions</a><a href="#" class="text-xs text-red-500 font-semibold">Delete</a></div>
    </div>
    @endforeach
</div>

{{-- Modal --}}
<div id="modal-add-role" data-modal class="modal" style="display:none;">
    <div class="modal-backdrop" onclick="closeModal()"></div>
    <div class="modal-box modal-box-sm">
        <div class="modal-header">
            <span>Add New Role</span>
            <button onclick="closeModal()" style="background:transparent;border:none;font-size:20px;cursor:pointer;color:#94a3b8;">×</button>
        </div>
        <div class="modal-body flex flex-col gap-4">
            <div><label class="form-label">Role Name</label><input class="form-input" placeholder="e.g. receptionist"></div>
            <div><label class="form-label">Description</label><input class="form-input" placeholder="Brief description"></div>
        </div>
        <div class="modal-footer">
            <button onclick="closeModal()" class="btn btn-secondary btn-sm">Cancel</button>
            <button class="btn btn-primary btn-sm">Create Role</button>
        </div>
    </div>
</div>
@endsection
