@extends('layouts.academic')
@section('title', 'FAQs')
@section('heading', 'FAQs — Web Content')
@section('header-actions')
    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">+ Add FAQ</a>
@endsection
@section('content')
@php
$faqs = [
    ['id'=>1,'question'=>'How do I apply for admission?',       'category'=>'Admission','order'=>1,'status'=>'Active'],
    ['id'=>2,'question'=>'What are the fee payment methods?',   'category'=>'Finance',  'order'=>2,'status'=>'Active'],
    ['id'=>3,'question'=>'Is hostel accommodation available?',  'category'=>'Hostel',   'order'=>3,'status'=>'Active'],
    ['id'=>4,'question'=>'What scholarships are available?',    'category'=>'Finance',  'order'=>4,'status'=>'Active'],
    ['id'=>5,'question'=>'How can I get my transcripts?',       'category'=>'Academic', 'order'=>5,'status'=>'Active'],
    ['id'=>6,'question'=>'What is the attendance requirement?', 'category'=>'Academic', 'order'=>6,'status'=>'Active'],
];
@endphp
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table>
        <thead><tr><th>Question</th><th>Category</th><th>Order</th><th>Status</th><th class="row-action-heading">Actions</th></tr></thead>
        <tbody>
        @foreach($faqs as $f)
        <tr>
            <td class="font-semibold text-gray-900">{{$f['question']}}</td>
            <td><span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-indigo-100 text-indigo-700">{{$f['category']}}</span></td>
            <td class="text-center font-bold text-gray-900">{{$f['order']}}</td>
            <td><span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-700">{{$f['status']}}</span></td>
            <td class="row-action-cell"><div class="row-actions"><x-row-action icon="edit" label="Edit" href="#" /><x-row-action icon="delete" label="Delete" href="#" /></div></td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
