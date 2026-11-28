@extends('layouts.academic')
@section('title', 'Designations')
@section('heading', 'Designations')
@section('header-actions')
    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">+ Add Designation</a>
@endsection
@section('content')
<div class="grid grid-cols-3 gap-5" style="grid-template-columns:2fr 1fr">
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table>
        <thead><tr><th>#</th><th>Designation</th><th>Department</th><th>Level</th><th>Staff Count</th><th>Action</th></tr></thead>
        <tbody>
        @foreach([['1','Professor','Academic','Senior',6],['2','Associate Professor','Academic','Mid',5],['3','Lecturer','Academic','Junior',8],['4','Lab Instructor','Academic','Junior',3],['5','Admin Officer','Administration','Mid',2]] as $d)
        <tr>
            <td class="text-gray-400">{{$d[0]}}</td>
            <td class="font-semibold">{{$d[1]}}</td>
            <td class="text-gray-500">{{$d[2]}}</td>
            <td><span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $d[3]==='Senior' ? 'bg-blue-50 text-blue-600' : ($d[3]==='Mid' ? 'bg-amber-100 text-amber-800' : 'bg-green-100 text-green-800') }}">{{$d[3]}}</span></td>
            <td class="text-center font-bold">{{$d[4]}}</td>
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
    <div class="text-sm font-bold text-gray-900 mb-4">➕ Add Designation</div>
    <div class="flex flex-col gap-3">
        <div><label class="form-label">Designation Name</label><input class="form-input" placeholder="e.g. Professor"></div>
        <div><label class="form-label">Department</label><select class="form-select"><option>Academic</option><option>Administration</option></select></div>
        <div><label class="form-label">Level</label><select class="form-select"><option>Senior</option><option>Mid</option><option>Junior</option></select></div>
        <button class="btn btn-primary">Save</button>
    </div>
</div>
</div>
@endsection
