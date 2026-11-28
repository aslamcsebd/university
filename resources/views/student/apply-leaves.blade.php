@extends('layouts.academic')
@section('title', 'Apply Leaves')
@section('heading', 'Apply Leaves')
@section('header-actions')
    <span class="text-xs text-gray-400 px-2 py-1.5">Semester 1 · 2025</span>
    <button onclick="openModal('modal-apply')" class="btn btn-primary">+ Apply Leave</button>
@endsection
@section('content')
@php
$leaves = [
    ['id'=>'LV-001','type'=>'Medical',  'from'=>'Jun 10, 2025','to'=>'Jun 11, 2025','days'=>2,'reason'=>'Fever and flu, doctor advised rest',          'status'=>'Approved','applied'=>'Jun 09, 2025'],
    ['id'=>'LV-002','type'=>'Personal', 'from'=>'Jun 20, 2025','to'=>'Jun 20, 2025','days'=>1,'reason'=>'Family function attendance',                   'status'=>'Approved','applied'=>'Jun 18, 2025'],
    ['id'=>'LV-003','type'=>'Medical',  'from'=>'Jul 03, 2025','to'=>'Jul 04, 2025','days'=>2,'reason'=>'Dental surgery follow-up appointment',          'status'=>'Pending', 'applied'=>'Jul 02, 2025'],
    ['id'=>'LV-004','type'=>'Emergency','from'=>'Jul 08, 2025','to'=>'Jul 08, 2025','days'=>1,'reason'=>'Family emergency — travel required',            'status'=>'Pending', 'applied'=>'Jul 07, 2025'],
    ['id'=>'LV-005','type'=>'Personal', 'from'=>'May 15, 2025','to'=>'May 15, 2025','days'=>1,'reason'=>'Personal work',                                'status'=>'Rejected','applied'=>'May 14, 2025'],
];
$approved=count(array_filter($leaves,fn($l)=>$l['status']==='Approved'));
$pending=count(array_filter($leaves,fn($l)=>$l['status']==='Pending'));
$totalDays=array_sum(array_column($leaves,'days'));
@endphp
<div class="grid grid-cols-4 gap-4 mb-6">
    @foreach([['Total Applied',count($leaves),'📋'],['Approved',$approved,'✅'],['Pending',$pending,'⏳'],['Total Days',$totalDays,'📅']] as $s)
    <x-stat-card :value="$s[1]" :label="$s[0]" :symbol="$s[2]" accent="text-gray-900" />
    @endforeach
</div>

<div class="grid grid-cols-3 gap-4 mb-5">
    @foreach($leaves as $leave)
    @php
        $statusClasses=['Approved'=>'bg-green-100 text-green-700','Pending'=>'bg-amber-100 text-amber-700','Rejected'=>'bg-red-100 text-red-700'];
        $typeClasses=['Medical'=>'bg-blue-100 text-blue-700','Personal'=>'bg-purple-100 text-purple-700','Emergency'=>'bg-red-100 text-red-700'];
        $borderColor=['Approved'=>'#10b981','Pending'=>'#f59e0b','Rejected'=>'#ef4444'][$leave['status']];
    @endphp
    <div class="bg-white rounded-xl border border-gray-200 border-t-4 p-4" style="border-top-color:{{$borderColor}}">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs text-gray-400 font-semibold">{{$leave['id']}}</span>
            <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $statusClasses[$leave['status']] }}">{{$leave['status']}}</span>
        </div>
        <div class="flex items-center gap-2 mb-2">
            <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $typeClasses[$leave['type']] ?? 'bg-gray-100 text-gray-600' }}">{{$leave['type']}}</span>
            <span class="text-xs font-bold" style="color:{{$borderColor}}">{{$leave['days']}} day{{$leave['days']>1?'s':''}}</span>
        </div>
        <p class="text-xs text-gray-600 mb-3 leading-relaxed">{{$leave['reason']}}</p>
        <div class="bg-gray-50 rounded-lg p-3 space-y-1.5">
            @foreach([['From',$leave['from']],['To',$leave['to']],['Applied',$leave['applied']]] as $r)
            <div class="flex justify-between text-xs">
                <span class="text-gray-400">{{$r[0]}}</span>
                <span class="font-semibold text-gray-900">{{$r[1]}}</span>
            </div>
            @endforeach
        </div>
        @if($leave['status']==='Pending')
        <button class="mt-3 w-full py-1.5 bg-red-50 text-red-700 rounded-lg text-xs font-semibold border border-red-200 hover:bg-red-100">Cancel Request</button>
        @endif
    </div>
    @endforeach
</div>

{{-- Apply Leave Modal --}}
<div id="modal-apply" data-modal class="modal" style="display:none;">
    <div class="modal-backdrop" onclick="closeModal()"></div>
    <div class="modal-box">
        <div class="modal-header">
            <span>Apply for Leave</span>
            <button onclick="closeModal()" style="background:none;border:none;font-size:20px;cursor:pointer;color:#94a3b8;">×</button>
        </div>
        <div class="modal-body flex flex-col gap-4">
            <div><label class="form-label">Leave Type</label><select class="form-select"><option>Medical</option><option>Personal</option><option>Emergency</option></select></div>
            <div class="grid grid-cols-2 gap-3">
                <div><label class="form-label">From Date</label><input type="date" class="form-input"></div>
                <div><label class="form-label">To Date</label><input type="date" class="form-input"></div>
            </div>
            <div><label class="form-label">Reason</label><textarea class="form-input" rows="3" placeholder="Explain reason for leave..."></textarea></div>
            <div><label class="form-label">Attach Document (optional)</label><input type="file" class="form-input"></div>
        </div>
        <div class="modal-footer">
            <button onclick="closeModal()" class="btn btn-secondary btn-sm">Cancel</button>
            <button class="btn btn-primary btn-sm">Submit Application</button>
        </div>
    </div>
</div>
@endsection
