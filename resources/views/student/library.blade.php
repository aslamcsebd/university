@extends('layouts.academic')
@section('title', 'Library')
@section('heading', 'Library')
@section('header-actions')
    <span class="text-xs text-gray-400 px-2 py-1.5">Semester 1 · 2025</span>
    <button onclick="openModal('modal-request')" class="btn btn-primary">+ Request Book</button>
@endsection
@section('content')
@php
$borrowed = [
    ['id'=>'LIB-001','title'=>'Introduction to Algorithms','author'=>'Cormen et al.',  'category'=>'Computer Science','issued'=>'Jun 20, 2025','due'=>'Jul 20, 2025','status'=>'Overdue'],
    ['id'=>'LIB-002','title'=>'Calculus: Early Transcendentals','author'=>'James Stewart','category'=>'Mathematics',    'issued'=>'Jul 01, 2025','due'=>'Jul 31, 2025','status'=>'Active'],
    ['id'=>'LIB-003','title'=>'Database System Concepts',   'author'=>'Silberschatz',   'category'=>'Computer Science','issued'=>'Jul 05, 2025','due'=>'Aug 05, 2025','status'=>'Active'],
];
$history = [
    ['title'=>'Clean Code',               'author'=>'Robert C. Martin','issued'=>'Mar 10, 2025','returned'=>'Apr 02, 2025','fine'=>0],
    ['title'=>'The Pragmatic Programmer', 'author'=>'Hunt & Thomas',   'issued'=>'Feb 01, 2025','returned'=>'Feb 28, 2025','fine'=>0],
    ['title'=>'Operating System Concepts','author'=>'Silberschatz',    'issued'=>'Jan 05, 2025','returned'=>'Jan 30, 2025','fine'=>0],
    ['title'=>'Discrete Mathematics',     'author'=>'Kenneth Rosen',   'issued'=>'Apr 10, 2025','returned'=>'May 15, 2025','fine'=>50],
];
$overdue=count(array_filter($borrowed,fn($b)=>$b['status']==='Overdue'));
$totalFine=array_sum(array_column($history,'fine'));
@endphp
<div class="grid grid-cols-4 gap-4 mb-6">
    @foreach([['Borrowed',count($borrowed),'📚'],['Overdue',$overdue,'⚠'],['Returned',count($history),'✅'],['Total Fine','$'.$totalFine,'💰']] as $s)
    <x-stat-card :value="$s[1]" :label="$s[0]" :symbol="$s[2]" accent="text-gray-900" />
    @endforeach
</div>

<div class="bg-white rounded-xl border border-gray-200 overflow-hidden mb-5">
    <div class="px-5 py-3 border-b border-gray-200"><span class="font-semibold text-gray-900 text-sm">📖 Currently Borrowed</span></div>
    <table>
        <thead><tr><th>Book</th><th>Category</th><th>Issued</th><th>Due Date</th><th>Status</th><th class="row-action-heading">Actions</th></tr></thead>
        <tbody>
        @foreach($borrowed as $b)
        <tr>
            <td>
                <div class="font-semibold text-gray-900 text-sm">{{$b['title']}}</div>
                <div class="text-xs text-gray-400">{{$b['author']}}</div>
            </td>
            <td class="text-gray-500 text-xs">{{$b['category']}}</td>
            <td class="text-gray-500 text-xs">{{$b['issued']}}</td>
            <td class="font-semibold text-xs {{ $b['status']==='Overdue' ? 'text-red-500' : 'text-gray-900' }}">{{$b['due']}}</td>
            <td><span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $b['status']==='Active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">{{$b['status']}}</span></td>
            <td class="row-action-cell"><x-row-action icon="return" label="Renew" show-label href="#" /></td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>

<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <div class="px-5 py-3 border-b border-gray-200"><span class="font-semibold text-gray-900 text-sm">📋 Borrowing History</span></div>
    <table>
        <thead><tr><th>Book</th><th>Issued</th><th>Returned</th><th>Fine</th></tr></thead>
        <tbody>
        @foreach($history as $h)
        <tr>
            <td>
                <div class="font-semibold text-gray-900 text-sm">{{$h['title']}}</div>
                <div class="text-xs text-gray-400">{{$h['author']}}</div>
            </td>
            <td class="text-gray-500 text-xs">{{$h['issued']}}</td>
            <td class="text-gray-500 text-xs">{{$h['returned']}}</td>
            <td class="{{ $h['fine']>0 ? 'text-red-500 font-bold' : 'text-gray-400' }} text-sm">${{$h['fine']}}</td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>

<div id="modal-request" data-modal class="modal" style="display:none;">
    <div class="modal-backdrop" onclick="closeModal()"></div>
    <div class="modal-box modal-box-sm">
        <div class="modal-header">
            <span>Request a Book</span>
            <button onclick="closeModal()" style="background:none;border:none;font-size:20px;cursor:pointer;color:#94a3b8;">×</button>
        </div>
        <div class="modal-body flex flex-col gap-3">
            <div><label class="form-label">Book Title</label><input class="form-input" placeholder="Enter book title"></div>
            <div><label class="form-label">Author</label><input class="form-input" placeholder="Author name"></div>
            <div><label class="form-label">Note</label><textarea class="form-input" rows="2" placeholder="Reason for request (optional)"></textarea></div>
        </div>
        <div class="modal-footer">
            <button onclick="closeModal()" class="btn btn-secondary btn-sm">Cancel</button>
            <button class="btn btn-primary btn-sm">Submit Request</button>
        </div>
    </div>
</div>
@endsection
