@extends('layouts.academic')
@section('title', 'Leave Types')
@section('heading', 'Leave Types')
@section('header-actions')
    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">+ Add Type</a>
@endsection
@section('content')
<div class="grid gap-5" style="grid-template-columns:2fr 1fr">
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table>
        <thead><tr><th>#</th><th>Leave Type</th><th>Days Allowed</th><th>Paid</th><th>Carry Forward</th><th>Action</th></tr></thead>
        <tbody>
        @foreach([['1','Medical Leave',12,true,false,'text-red-500','bg-red-50'],['2','Personal Leave',6,true,false,'text-blue-600','bg-blue-50'],['3','Annual Leave',20,true,true,'text-green-600','bg-green-100'],['4','Emergency Leave',3,true,false,'text-amber-500','bg-amber-50'],['5','Unpaid Leave',30,false,false,'text-gray-400','bg-gray-100']] as $t)
        <tr>
            <td class="text-gray-400">{{$t[0]}}</td>
            <td><span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{$t[6]}} {{$t[5]}}">{{$t[1]}}</span></td>
            <td class="text-center font-bold">{{$t[2]}}</td>
            <td class="text-center"><span class="text-base">{{$t[3]?'✅':'❌'}}</span></td>
            <td class="text-center"><span class="text-base">{{$t[4]?'✅':'❌'}}</span></td>
            <td class="flex gap-2">
                <a href="#" class="text-xs text-blue-600 font-semibold hover:underline">Edit</a>
                <a href="#" class="text-xs text-red-500 font-semibold hover:underline">Delete</a>
            </td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
<div class="bg-white rounded-xl border border-gray-200 p-6">
    <div class="text-sm font-bold text-gray-900 mb-4">➕ Add Leave Type</div>
    <div class="flex flex-col gap-3">
        <div><label class="form-label">Type Name</label><input class="form-input" placeholder="e.g. Medical Leave"></div>
        <div><label class="form-label">Days Allowed</label><input type="number" class="form-input" placeholder="12"></div>
        <label class="flex items-center gap-2 text-sm cursor-pointer"><input type="checkbox" checked> Paid Leave</label>
        <label class="flex items-center gap-2 text-sm cursor-pointer"><input type="checkbox"> Carry Forward</label>
        <button class="btn btn-primary">Save</button>
    </div>
</div>
</div>
@endsection
