@extends('layouts.academic')
@section('title', 'Exam Types')
@section('heading', 'Exam Types')
@section('header-actions')
    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">+ Add Type</a>
@endsection
@section('content')
<div class="grid grid-cols-3 gap-5">
<div class="col-span-2 bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table>
        <thead><tr><th>Exam Type</th><th>Max Marks</th><th>Pass Marks</th><th>Duration</th><th>Weightage</th><th class="row-action-heading">Actions</th></tr></thead>
        <tbody>
        @foreach([['1','Mid-Term','100','40','3 hrs','30%'],['2','Final Exam','100','40','3 hrs','50%'],['3','Quiz','20','8','30 mins','10%'],['4','Assignment','20','8','—','10%'],['5','Practical','50','20','2 hrs','—']] as $t)
        <tr>
            <td><span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-indigo-100 text-indigo-700">{{$t[1]}}</span></td>
            <td class="text-center font-bold text-gray-900">{{$t[2]}}</td>
            <td class="text-center font-bold text-red-500">{{$t[3]}}</td>
            <td class="text-gray-500">{{$t[4]}}</td>
            <td class="font-bold text-blue-600">{{$t[5]}}</td>
            <td class="row-action-cell"><div class="row-actions"><x-row-action icon="edit" label="Edit" href="#" /><x-row-action icon="delete" label="Delete" href="#" /></div></td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
<div class="bg-white rounded-xl border border-gray-200 p-6">
    <div class="text-sm font-bold text-gray-900 mb-4">➕ Add Exam Type</div>
    <div class="flex flex-col gap-3">
        <div><label class="form-label">Type Name</label><input class="form-input" placeholder="e.g. Mid-Term"></div>
        <div><label class="form-label">Max Marks</label><input type="number" class="form-input" placeholder="100"></div>
        <div><label class="form-label">Pass Marks</label><input type="number" class="form-input" placeholder="40"></div>
        <div><label class="form-label">Duration</label><input class="form-input" placeholder="e.g. 3 hrs"></div>
        <div><label class="form-label">Weightage (%)</label><input type="number" class="form-input" placeholder="30"></div>
        <button class="btn btn-primary">Save</button>
    </div>
</div>
</div>
@endsection
