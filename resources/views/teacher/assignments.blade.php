@extends('layouts.academic')
@section('title', 'My Assignments')
@section('heading', 'My Assignments')
@section('header-actions')
    <button onclick="openModal('modal-add')" class="btn btn-primary">+ New Assignment</button>
@endsection
@section('content')
@php
$assignments = [
    ['title'=>'Binary Tree Implementation','subject'=>'Data Structures','code'=>'CS201','due'=>'Jul 20, 2025','submitted'=>28,'total'=>32,'status'=>'Active'],
    ['title'=>'ER Diagram Design',         'subject'=>'Database Systems','code'=>'CS301','due'=>'Jul 22, 2025','submitted'=>20,'total'=>28,'status'=>'Active'],
    ['title'=>'UML Class Diagram',         'subject'=>'Soft. Engineering','code'=>'CS302','due'=>'Jul 15, 2025','submitted'=>30,'total'=>30,'status'=>'Closed'],
    ['title'=>'Sorting Algorithm Analysis','subject'=>'Algorithms',      'code'=>'CS401','due'=>'Aug 01, 2025','submitted'=>5, 'total'=>30,'status'=>'Active'],
    ['title'=>'SQL Query Optimization',    'subject'=>'Database Systems','code'=>'CS301','due'=>'Jun 30, 2025','submitted'=>28,'total'=>28,'status'=>'Closed'],
];
@endphp
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table>
        <thead><tr><th>Title</th><th>Subject</th><th>Due Date</th><th>Submissions</th><th>Status</th><th class="row-action-heading">Actions</th></tr></thead>
        <tbody>
        @foreach($assignments as $a)
        @php $pct = round($a['submitted']/$a['total']*100); @endphp
        <tr>
            <td class="font-semibold text-gray-900">{{$a['title']}}</td>
            <td>
                <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-indigo-100 text-indigo-700">{{$a['code']}}</span>
                <div class="text-xs text-gray-400 mt-0.5">{{$a['subject']}}</div>
            </td>
            <td class="text-gray-500 text-xs">{{$a['due']}}</td>
            <td>
                <div class="text-xs font-semibold text-gray-900 mb-1">{{$a['submitted']}}/{{$a['total']}} <span class="text-gray-400 font-normal">({{$pct}}%)</span></div>
                <div class="h-1.5 bg-gray-100 rounded-full w-24 overflow-hidden"><div class="h-full bg-blue-500 rounded-full" style="width:{{$pct}}%"></div></div>
            </td>
            <td><span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $a['status']==='Active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">{{$a['status']}}</span></td>
            <td class="row-action-cell"><div class="row-actions"><x-row-action icon="view" label="View" href="#" /><x-row-action icon="edit" label="Edit" href="#" /></div></td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>

<div id="modal-add" data-modal class="modal" style="display:none;">
    <div class="modal-backdrop" onclick="closeModal()"></div>
    <div class="modal-box">
        <div class="modal-header">
            <span>+ New Assignment</span>
            <button onclick="closeModal()" style="background:none;border:none;font-size:20px;cursor:pointer;color:#94a3b8;">×</button>
        </div>
        <div class="modal-body flex flex-col gap-4">
            <div><label class="form-label">Title</label><input class="form-input" placeholder="Assignment title"></div>
            <div class="grid grid-cols-2 gap-3">
                <div><label class="form-label">Subject</label>
                    <select class="form-select"><option>Data Structures (CS201)</option><option>Database Systems (CS301)</option><option>Software Engineering (CS302)</option><option>Algorithms (CS401)</option></select>
                </div>
                <div><label class="form-label">Due Date</label><input type="date" class="form-input"></div>
            </div>
            <div><label class="form-label">Description</label><textarea class="form-input" rows="3" placeholder="Assignment details..."></textarea></div>
        </div>
        <div class="modal-footer">
            <button onclick="closeModal()" class="btn btn-secondary btn-sm">Cancel</button>
            <button class="btn btn-primary btn-sm">Create Assignment</button>
        </div>
    </div>
</div>
@endsection
