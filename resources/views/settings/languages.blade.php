@extends('layouts.academic')
@section('title', 'Languages')
@section('heading', 'Languages')
@section('header-actions')
    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">+ Add Language</a>
@endsection
@section('content')
@php
$langs = [
    ['id'=>1,'name'=>'English','code'=>'en','direction'=>'LTR','default'=>true, 'status'=>'Active'],
    ['id'=>2,'name'=>'Spanish','code'=>'es','direction'=>'LTR','default'=>false,'status'=>'Active'],
    ['id'=>3,'name'=>'French', 'code'=>'fr','direction'=>'LTR','default'=>false,'status'=>'Active'],
    ['id'=>4,'name'=>'Arabic', 'code'=>'ar','direction'=>'RTL','default'=>false,'status'=>'Inactive'],
];
@endphp
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table>
        <thead><tr><th>Language</th><th>Code</th><th>Direction</th><th>Default</th><th>Status</th><th class="row-action-heading">Actions</th></tr></thead>
        <tbody>
        @foreach($langs as $l)
        <tr>
            <td class="font-bold text-gray-900">{{$l['name']}}</td>
            <td class="font-bold text-blue-600">{{$l['code']}}</td>
            <td><span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-indigo-100 text-indigo-700">{{$l['direction']}}</span></td>
            <td>@if($l['default'])<span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-700">Default</span>@endif</td>
            <td><span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $l['status']==='Active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">{{$l['status']}}</span></td>
            <td class="row-action-cell"><div class="row-actions"><x-row-action icon="edit" label="Edit" href="#" /><x-row-action icon="delete" label="Delete" href="#" /></div></td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
