@extends('layouts.academic')
@section('title', 'Student Field Settings')
@section('heading', 'Student Field Settings')
@section('header-actions')
    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">+ Add Field</a>
@endsection
@section('content')
@php
$fields = [
    ['id'=>1,'label'=>'Full Name',       'type'=>'Text',  'required'=>true, 'visible'=>true],
    ['id'=>2,'label'=>'Email',           'type'=>'Email', 'required'=>true, 'visible'=>true],
    ['id'=>3,'label'=>'Phone',           'type'=>'Phone', 'required'=>true, 'visible'=>true],
    ['id'=>4,'label'=>'Date of Birth',   'type'=>'Date',  'required'=>true, 'visible'=>true],
    ['id'=>5,'label'=>'Course',          'type'=>'Select','required'=>true, 'visible'=>true],
    ['id'=>6,'label'=>'Guardian Name',   'type'=>'Text',  'required'=>false,'visible'=>true],
    ['id'=>7,'label'=>'Blood Group',     'type'=>'Select','required'=>false,'visible'=>false],
    ['id'=>8,'label'=>'Previous School', 'type'=>'Text',  'required'=>false,'visible'=>true],
];
@endphp
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table>
        <thead><tr><th>#</th><th>Label</th><th>Type</th><th>Required</th><th>Visible</th><th>Action</th></tr></thead>
        <tbody>
        @foreach($fields as $f)
        <tr>
            <td class="text-gray-400">{{$f['id']}}</td>
            <td class="font-bold text-gray-900">{{$f['label']}}</td>
            <td><span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-indigo-100 text-indigo-700">{{$f['type']}}</span></td>
            <td><span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $f['required'] ? 'bg-red-100 text-red-700' : 'bg-gray-100 text-gray-500' }}">{{$f['required']?'Yes':'No'}}</span></td>
            <td><span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $f['visible'] ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">{{$f['visible']?'Yes':'No'}}</span></td>
            <td><div class="flex gap-3"><a href="#" class="text-xs text-blue-600 font-semibold">Edit</a><a href="#" class="text-xs text-red-500 font-semibold">Delete</a></div></td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
