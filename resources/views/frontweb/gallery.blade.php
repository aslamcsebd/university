@extends('layouts.academic')
@section('title', 'Gallery')
@section('heading', 'Gallery — Web Content')
@section('header-actions')
    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">+ Add Image</a>
@endsection
@section('content')
@php
$images = [
    ['id'=>1,'title'=>'Campus Main Building','category'=>'Campus', 'order'=>1,'status'=>'Active'],
    ['id'=>2,'title'=>'Science Laboratory',  'category'=>'Facility','order'=>2,'status'=>'Active'],
    ['id'=>3,'title'=>'Library Interior',    'category'=>'Facility','order'=>3,'status'=>'Active'],
    ['id'=>4,'title'=>'Sports Ground',       'category'=>'Sports',  'order'=>4,'status'=>'Active'],
    ['id'=>5,'title'=>'Graduation Ceremony', 'category'=>'Events',  'order'=>5,'status'=>'Active'],
    ['id'=>6,'title'=>'Cultural Fest 2023',  'category'=>'Events',  'order'=>6,'status'=>'Inactive'],
];
@endphp
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table>
        <thead><tr><th>Title</th><th>Category</th><th>Order</th><th>Status</th><th class="row-action-heading">Actions</th></tr></thead>
        <tbody>
        @foreach($images as $i)
        <tr>
            <td class="font-bold text-gray-900">{{$i['title']}}</td>
            <td><span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-indigo-100 text-indigo-700">{{$i['category']}}</span></td>
            <td class="text-center font-bold text-gray-900">{{$i['order']}}</td>
            <td><span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $i['status']==='Active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">{{$i['status']}}</span></td>
            <td class="row-action-cell"><div class="row-actions"><x-row-action icon="edit" label="Edit" href="#" /><x-row-action icon="delete" label="Delete" href="#" /></div></td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
