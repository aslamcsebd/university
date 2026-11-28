@extends('layouts.academic')
@section('title', 'Application Field Settings')
@section('heading', 'Application Field Settings')
@section('header-actions')
    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">+ Add Field</a>
@endsection
@section('content')
@php
$fields = [
    ['id'=>1,'label'=>'Applicant Name',  'type'=>'Text',    'required'=>true, 'visible'=>true],
    ['id'=>2,'label'=>'Email',           'type'=>'Email',   'required'=>true, 'visible'=>true],
    ['id'=>3,'label'=>'Phone',           'type'=>'Phone',   'required'=>true, 'visible'=>true],
    ['id'=>4,'label'=>'Course Applied',  'type'=>'Select',  'required'=>true, 'visible'=>true],
    ['id'=>5,'label'=>'Previous Grades', 'type'=>'Text',    'required'=>true, 'visible'=>true],
    ['id'=>6,'label'=>'Statement',       'type'=>'Textarea','required'=>false,'visible'=>true],
    ['id'=>7,'label'=>'Documents',       'type'=>'File',    'required'=>false,'visible'=>true],
];
@endphp
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table>
        <thead><tr><th>Label</th><th>Type</th><th>Required</th><th>Visible</th><th class="row-action-heading">Actions</th></tr></thead>
        <tbody>
        @foreach($fields as $f)
        <tr>
            <td class="font-bold text-gray-900">{{$f['label']}}</td>
            <td><span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-indigo-100 text-indigo-700">{{$f['type']}}</span></td>
            <td><span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $f['required'] ? 'bg-red-100 text-red-700' : 'bg-gray-100 text-gray-500' }}">{{$f['required']?'Yes':'No'}}</span></td>
            <td><span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $f['visible'] ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">{{$f['visible']?'Yes':'No'}}</span></td>
            <td class="row-action-cell"><div class="row-actions"><x-row-action icon="edit" label="Edit" href="#" /><x-row-action icon="delete" label="Delete" href="#" /></div></td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
