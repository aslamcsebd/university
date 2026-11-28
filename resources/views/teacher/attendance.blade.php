@extends('layouts.academic')
@section('title', 'Mark Attendance')
@section('heading', 'Mark Attendance')
@section('content')
@php
$students = [
    ['id'=>'STU-101','name'=>'Alice Johnson','avatar'=>'AJ','status'=>'present'],
    ['id'=>'STU-102','name'=>'Bob Smith',    'avatar'=>'BS','status'=>'present'],
    ['id'=>'STU-103','name'=>'Carol White',  'avatar'=>'CW','status'=>'absent'],
    ['id'=>'STU-104','name'=>'David Brown',  'avatar'=>'DB','status'=>'present'],
    ['id'=>'STU-105','name'=>'Eva Green',    'avatar'=>'EG','status'=>'late'],
    ['id'=>'STU-106','name'=>'Frank Lee',    'avatar'=>'FL','status'=>'present'],
];
@endphp
<div class="grid gap-4" style="grid-template-columns:280px 1fr;">
    <div class="bg-white rounded-xl border border-gray-200 p-5 flex flex-col gap-4 self-start">
        <div class="text-sm font-bold text-gray-900">🔍 Select Class</div>
        <div><label class="form-label">Subject</label>
            <select class="form-select"><option>Data Structures (CS201)</option><option>Database Systems (CS301)</option><option>Algorithms (CS401)</option></select>
        </div>
        <div><label class="form-label">Section</label><select class="form-select"><option>Section A</option><option>Section B</option><option>Section C</option></select></div>
        <div><label class="form-label">Date</label><input type="date" class="form-input" value="{{ date('Y-m-d') }}"></div>
        <button class="btn btn-primary w-full">Load Students</button>
        <div class="border-t border-gray-100 pt-3 flex flex-col gap-2">
            <div class="text-xs font-bold text-gray-700">Quick Actions</div>
            <button class="btn btn-secondary btn-sm w-full">✅ Mark All Present</button>
            <button class="btn btn-secondary btn-sm w-full">❌ Mark All Absent</button>
        </div>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-5 py-3 border-b border-gray-200 flex items-center justify-between">
            <div class="font-semibold text-gray-900 text-sm">✅ Data Structures — Section A · {{date('M d, Y')}}</div>
            <div class="flex gap-4 text-xs font-bold">
                <span class="text-green-600">✅ Present: 4</span>
                <span class="text-red-500">❌ Absent: 1</span>
                <span class="text-amber-500">⏰ Late: 1</span>
            </div>
        </div>
        <div class="p-4 grid grid-cols-3 gap-3">
            @foreach($students as $s)
            @php $border=$s['status']==='present'?'border-green-400':($s['status']==='absent'?'border-red-400':'border-amber-400'); @endphp
            <div class="border-2 {{ $border }} rounded-xl p-3 flex items-center gap-3">
                <div class="w-9 h-9 rounded-full bg-indigo-50 flex items-center justify-center text-xs font-bold text-indigo-600 flex-shrink-0">{{$s['avatar']}}</div>
                <div class="flex-1 min-w-0">
                    <div class="text-xs font-bold text-gray-900">{{$s['name']}}</div>
                    <div class="text-xs text-gray-400">{{$s['id']}}</div>
                </div>
                <select class="text-xs border border-gray-300 rounded px-1 py-0.5 bg-white">
                    <option {{ $s['status']==='present'?'selected':'' }}>present</option>
                    <option {{ $s['status']==='absent'?'selected':'' }}>absent</option>
                    <option {{ $s['status']==='late'?'selected':'' }}>late</option>
                </select>
            </div>
            @endforeach
        </div>
        <div class="px-5 py-3 border-t border-gray-100 flex justify-end gap-3">
            <button class="btn btn-secondary">Save Draft</button>
            <button class="btn btn-primary">✅ Submit Attendance</button>
        </div>
    </div>
</div>
@endsection
