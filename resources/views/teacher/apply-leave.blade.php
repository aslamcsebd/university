@extends('layouts.academic')
@section('title', 'Apply Leave')
@section('heading', 'Apply Leave')
@section('content')
<div class="grid grid-cols-2 gap-5">
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <div class="text-sm font-bold text-gray-900 mb-5">📋 Leave Application</div>
        <div class="flex flex-col gap-4">
            <div><label class="form-label">Leave Type</label><select class="form-select"><option>Medical Leave</option><option>Casual Leave</option><option>Personal Leave</option><option>Emergency Leave</option></select></div>
            <div class="grid grid-cols-2 gap-3">
                <div><label class="form-label">From Date</label><input type="date" class="form-input"></div>
                <div><label class="form-label">To Date</label><input type="date" class="form-input"></div>
            </div>
            <div><label class="form-label">Reason</label><textarea class="form-input" rows="4" placeholder="Describe the reason for leave..."></textarea></div>
            <div><label class="form-label">Attach Document (optional)</label><input type="file" class="form-input"></div>
            <button class="btn btn-primary">Submit Application</button>
        </div>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-5 py-3 border-b border-gray-200 font-semibold text-gray-900 text-sm">📊 Leave Balance</div>
        <div class="p-5 flex flex-col gap-3">
            @foreach([['Medical Leave','bg-red-500',12,4],['Casual Leave','bg-amber-500',10,3],['Personal Leave','bg-indigo-500',6,1],['Emergency Leave','bg-green-500',3,0]] as $l)
            @php $pct=round($l[3]/$l[2]*100); $rem=$l[2]-$l[3]; @endphp
            <div class="bg-gray-50 rounded-lg p-3">
                <div class="flex justify-between items-center mb-2">
                    <span class="text-sm font-semibold text-gray-900">{{$l[0]}}</span>
                    <span class="text-xs font-bold text-green-600">{{$rem}} / {{$l[2]}} remaining</span>
                </div>
                <div class="h-1.5 bg-gray-200 rounded-full overflow-hidden"><div class="h-full {{ $l[1] }} rounded-full" style="width:{{$pct}}%"></div></div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
