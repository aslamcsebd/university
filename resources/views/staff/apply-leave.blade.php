@extends('layouts.academic')
@section('title', 'Apply Leave')
@section('heading', 'Apply Leave')
@section('content')
<div class="grid grid-cols-2 gap-5">
<div class="bg-white rounded-xl border border-gray-200 p-6">
    <div class="text-sm font-bold text-gray-900 mb-5">🏖 Leave Application</div>
    <div class="flex flex-col gap-4">
        <div><label class="form-label">Leave Type</label><select class="form-select"><option>Medical Leave</option><option>Personal Leave</option><option>Family Emergency</option><option>Conference/Training</option></select></div>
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
    <div class="px-5 py-3 border-b border-gray-200 font-semibold text-gray-900 text-sm">My Leave Balance</div>
    <div class="p-5 flex flex-col gap-3">
        @foreach([['Medical Leave',12,8,4,'bg-red-500'],['Personal Leave',6,4,2,'bg-indigo-500'],['Annual Leave',20,15,5,'bg-green-500'],['Emergency Leave',3,1,2,'bg-amber-500']] as $l)
        @php $pct=round($l[2]/$l[1]*100); @endphp
        <div class="bg-gray-50 rounded-lg p-3">
            <div class="flex justify-between mb-2">
                <span class="text-sm font-semibold text-gray-900">{{$l[0]}}</span>
                <span class="text-xs text-gray-500">{{$l[2]}} used / {{$l[1]}} total</span>
            </div>
            <div class="h-1.5 bg-gray-200 rounded-full overflow-hidden"><div class="h-full {{ $l[4] }} rounded-full" style="width:{{$pct}}%"></div></div>
            <div class="text-xs text-green-600 font-semibold mt-1.5">{{$l[3]}} days remaining</div>
        </div>
        @endforeach
    </div>
</div>
</div>
@endsection
