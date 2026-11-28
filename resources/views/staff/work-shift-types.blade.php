@extends('layouts.academic')
@section('title', 'Work Shift Types')
@section('heading', 'Work Shift Types')
@section('header-actions')
    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">+ Add Shift</a>
@endsection
@section('content')
<div class="grid gap-5" style="grid-template-columns:2fr 1fr">
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table>
        <thead><tr><th>#</th><th>Shift Name</th><th>Start Time</th><th>End Time</th><th>Hours</th><th>Staff</th><th>Action</th></tr></thead>
        <tbody>
        @foreach([['1','Morning Shift','08:00 AM','02:00 PM','6 hrs',12,'text-blue-600','bg-blue-50'],['2','Afternoon Shift','02:00 PM','08:00 PM','6 hrs',8,'text-amber-500','bg-amber-50'],['3','Full Day','08:00 AM','05:00 PM','9 hrs',4,'text-green-600','bg-green-100']] as $s)
        <tr>
            <td class="text-gray-400">{{$s[0]}}</td>
            <td><span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{$s[7]}} {{$s[6]}}">{{$s[1]}}</span></td>
            <td class="font-semibold text-gray-900">{{$s[2]}}</td>
            <td class="font-semibold text-gray-900">{{$s[3]}}</td>
            <td class="text-gray-500">{{$s[4]}}</td>
            <td class="text-center font-bold">{{$s[5]}}</td>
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
    <div class="text-sm font-bold text-gray-900 mb-4">➕ Add Shift</div>
    <div class="flex flex-col gap-3">
        <div><label class="form-label">Shift Name</label><input class="form-input" placeholder="e.g. Morning Shift"></div>
        <div><label class="form-label">Start Time</label><input type="time" class="form-input" value="08:00"></div>
        <div><label class="form-label">End Time</label><input type="time" class="form-input" value="14:00"></div>
        <div><label class="form-label">Break (mins)</label><input type="number" class="form-input" value="30"></div>
        <button class="btn btn-primary">Save</button>
    </div>
</div>
</div>
@endsection
