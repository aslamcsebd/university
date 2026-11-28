@extends('layouts.academic')
@section('title', 'Academic Terms')
@section('heading', 'Academic Terms')
@section('header-actions')
    <button class="btn btn-primary" onclick="openModal('modal-add')">+ New Term</button>
@endsection
@section('content')
@php
$terms = [
    ['id'=>1,'year'=>2025,'name'=>'Semester 1',      'start'=>'2025-01-13','end'=>'2025-05-09','status'=>'Active'],
    ['id'=>2,'year'=>2025,'name'=>'Semester 2',      'start'=>'2025-06-02','end'=>'2025-09-26','status'=>'Upcoming'],
    ['id'=>3,'year'=>2024,'name'=>'Semester 2',      'start'=>'2024-06-03','end'=>'2024-09-27','status'=>'Completed'],
    ['id'=>4,'year'=>2024,'name'=>'Semester 1',      'start'=>'2024-01-15','end'=>'2024-05-10','status'=>'Completed'],
    ['id'=>5,'year'=>2025,'name'=>'Short Course Term','start'=>'2025-07-07','end'=>'2025-08-15','status'=>'Upcoming'],
];
$statusClasses=['Active'=>'bg-green-100 text-green-700','Upcoming'=>'bg-blue-100 text-blue-700','Completed'=>'bg-gray-100 text-gray-600'];
@endphp
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <div class="px-5 py-3 border-b border-gray-200 flex items-center justify-between">
        <span class="font-semibold text-gray-900 text-sm">{{count($terms)}} Terms</span>
        <select class="form-select" style="width:140px;"><option>All Years</option><option>2025</option><option>2024</option></select>
    </div>
    <table>
        <thead><tr><th>Year</th><th>Term Name</th><th>Start Date</th><th>End Date</th><th>Duration</th><th>Status</th><th class="row-action-heading">Actions</th></tr></thead>
        <tbody>
        @foreach($terms as $t)
        @php $weeks=round((strtotime($t['end'])-strtotime($t['start']))/604800); @endphp
        <tr>
            <td class="font-bold text-gray-900">{{$t['year']}}</td>
            <td class="font-semibold text-gray-900">{{$t['name']}}</td>
            <td class="text-gray-500">{{date('d M Y',strtotime($t['start']))}}</td>
            <td class="text-gray-500">{{date('d M Y',strtotime($t['end']))}}</td>
            <td class="text-gray-500">{{$weeks}} weeks</td>
            <td><span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $statusClasses[$t['status']] ?? 'bg-gray-100 text-gray-600' }}">{{$t['status']}}</span></td>
            <td class="row-action-cell"><div class="row-actions"><x-row-action icon="edit" label="Edit" onclick="openModal('modal-edit')" /><x-row-action icon="delete" label="Delete" type="submit" /></div></td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>

<div id="modal-add" data-modal class="modal" style="display:none;">
    <div class="modal-backdrop" onclick="closeModal()"></div>
    <div class="modal-box">
        <div class="modal-header"><span>New Academic Term</span><button onclick="closeModal()" style="background:none;border:none;font-size:20px;cursor:pointer;color:#94a3b8;">×</button></div>
        <div class="modal-body flex flex-col gap-4">
            <div><label class="form-label">Organisation</label><select class="form-select"><option>Faculty of Engineering</option><option>Faculty of Science</option></select></div>
            <div class="grid grid-cols-2 gap-3">
                <div><label class="form-label">Year</label><input type="number" class="form-input" value="2025"></div>
                <div><label class="form-label">Term Name</label><input class="form-input" placeholder="e.g. Semester 1"></div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div><label class="form-label">Start Date</label><input type="date" class="form-input"></div>
                <div><label class="form-label">End Date</label><input type="date" class="form-input"></div>
            </div>
            <div><label class="form-label">Status</label><select class="form-select"><option>Upcoming</option><option>Active</option><option>Completed</option></select></div>
        </div>
        <div class="modal-footer">
            <button onclick="closeModal()" class="btn btn-secondary btn-sm">Cancel</button>
            <button class="btn btn-primary btn-sm">Create Term</button>
        </div>
    </div>
</div>

<div id="modal-edit" data-modal class="modal" style="display:none;">
    <div class="modal-backdrop" onclick="closeModal()"></div>
    <div class="modal-box">
        <div class="modal-header"><span>Edit Term</span><button onclick="closeModal()" style="background:none;border:none;font-size:20px;cursor:pointer;color:#94a3b8;">×</button></div>
        <div class="modal-body flex flex-col gap-4">
            <div class="grid grid-cols-2 gap-3">
                <div><label class="form-label">Year</label><input type="number" class="form-input" value="2025"></div>
                <div><label class="form-label">Term Name</label><input class="form-input" value="Semester 1"></div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div><label class="form-label">Start Date</label><input type="date" class="form-input" value="2025-01-13"></div>
                <div><label class="form-label">End Date</label><input type="date" class="form-input" value="2025-05-09"></div>
            </div>
            <div><label class="form-label">Status</label><select class="form-select"><option selected>Active</option><option>Upcoming</option><option>Completed</option></select></div>
        </div>
        <div class="modal-footer">
            <button onclick="closeModal()" class="btn btn-secondary btn-sm">Cancel</button>
            <button class="btn btn-primary btn-sm">Save Changes</button>
        </div>
    </div>
</div>
@endsection
