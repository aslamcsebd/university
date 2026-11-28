@extends('layouts.academic')
@section('title', 'Grading Systems')
@section('heading', 'Grading Systems')
@section('header-actions')
    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">+ Add Grade</a>
@endsection
@section('content')
<div class="grid grid-cols-2 gap-5">
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <div class="px-5 py-3 border-b border-gray-200 font-semibold text-gray-900 text-sm">📊 Grading Scale</div>
    <table>
        <thead><tr><th>Grade</th><th>Marks Range</th><th>GPA Points</th><th>Remark</th><th class="row-action-heading">Actions</th></tr></thead>
        <tbody>
        @foreach([['A+','90-100','4.0','Outstanding','bg-green-100 text-green-700'],['A','80-89','3.7','Excellent','bg-indigo-100 text-indigo-700'],['B+','70-79','3.3','Very Good','bg-sky-100 text-sky-700'],['B','60-69','3.0','Good','bg-amber-100 text-amber-700'],['C','50-59','2.0','Average','bg-purple-100 text-purple-700'],['F','0-49','0.0','Fail','bg-red-100 text-red-700']] as $g)
        <tr>
            <td><span class="px-2.5 py-0.5 rounded-full text-sm font-bold {{ $g[4] }}">{{$g[0]}}</span></td>
            <td class="font-semibold text-gray-900">{{$g[1]}}</td>
            <td class="font-bold text-blue-600">{{$g[2]}}</td>
            <td class="text-gray-500">{{$g[3]}}</td>
            <td class="row-action-cell"><div class="row-actions"><x-row-action icon="edit" label="Edit" href="#" /><x-row-action icon="delete" label="Delete" href="#" /></div></td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
<div class="bg-white rounded-xl border border-gray-200 p-6">
    <div class="text-sm font-bold text-gray-900 mb-5">➕ Add / Edit Grade</div>
    <div class="flex flex-col gap-3">
        <div><label class="form-label">Grade Letter</label><input class="form-input" placeholder="e.g. A+"></div>
        <div class="grid grid-cols-2 gap-3">
            <div><label class="form-label">Marks From</label><input type="number" class="form-input" placeholder="0"></div>
            <div><label class="form-label">Marks To</label><input type="number" class="form-input" placeholder="100"></div>
        </div>
        <div><label class="form-label">GPA Points</label><input type="number" step="0.1" class="form-input" placeholder="4.0"></div>
        <div><label class="form-label">Remark</label><input class="form-input" placeholder="e.g. Outstanding"></div>
        <div><label class="form-label">Color</label><input type="color" class="form-input" value="#10b981" style="height:40px;cursor:pointer;"></div>
        <button class="btn btn-primary">Save Grade</button>
    </div>
</div>
</div>
@endsection
