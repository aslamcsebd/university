@extends('layouts.academic')
@section('title', 'Mark Distribution')
@section('heading', 'Mark Distribution')
@section('header-actions')
    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">+ Add Distribution</a>
@endsection
@section('content')
@php
$distributions = [
    ['program'=>'B.Sc CS',    'semester'=>'All','mid'=>30,'final'=>50,'assignment'=>10,'quiz'=>10,'total'=>100],
    ['program'=>'B.E Civil',  'semester'=>'All','mid'=>30,'final'=>50,'assignment'=>10,'quiz'=>10,'total'=>100],
    ['program'=>'B.A English','semester'=>'All','mid'=>40,'final'=>40,'assignment'=>10,'quiz'=>10,'total'=>100],
    ['program'=>'B.Com',      'semester'=>'All','mid'=>35,'final'=>45,'assignment'=>10,'quiz'=>10,'total'=>100],
];
@endphp
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden mb-5">
    <table>
        <thead><tr><th>Program</th><th>Semester</th><th class="text-center">Mid-Term %</th><th class="text-center">Final %</th><th class="text-center">Assignment %</th><th class="text-center">Quiz %</th><th class="text-center">Total</th><th class="row-action-heading">Actions</th></tr></thead>
        <tbody>
        @foreach($distributions as $d)
        <tr>
            <td class="font-semibold text-gray-900">{{$d['program']}}</td>
            <td class="text-gray-500">{{$d['semester']}}</td>
            <td class="text-center"><span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-indigo-100 text-indigo-700">{{$d['mid']}}%</span></td>
            <td class="text-center"><span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-700">{{$d['final']}}%</span></td>
            <td class="text-center"><span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-700">{{$d['assignment']}}%</span></td>
            <td class="text-center"><span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-purple-100 text-purple-700">{{$d['quiz']}}%</span></td>
            <td class="text-center font-bold text-gray-900">{{$d['total']}}%</td>
            <td class="row-action-cell"><x-row-action icon="edit" label="Edit" href="#" /></td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
<div class="bg-white rounded-xl border border-gray-200 p-6 max-w-lg">
    <div class="text-sm font-bold text-gray-900 mb-4">➕ Add Distribution</div>
    <div class="flex flex-col gap-3">
        <div><label class="form-label">Program</label><select class="form-select"><option>B.Sc CS</option></select></div>
        <div><label class="form-label">Semester</label><select class="form-select"><option>All</option><option>Semester 1</option></select></div>
        <div class="grid grid-cols-2 gap-3">
            <div><label class="form-label">Mid-Term %</label><input type="number" class="form-input" value="30"></div>
            <div><label class="form-label">Final %</label><input type="number" class="form-input" value="50"></div>
            <div><label class="form-label">Assignment %</label><input type="number" class="form-input" value="10"></div>
            <div><label class="form-label">Quiz %</label><input type="number" class="form-input" value="10"></div>
        </div>
        <button class="btn btn-primary">Save</button>
    </div>
</div>
@endsection
