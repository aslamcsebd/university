@extends('layouts.academic')
@section('title', 'Testimonials')
@section('heading', 'Testimonials — Web Content')
@section('header-actions')
    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">+ Add Testimonial</a>
@endsection
@section('content')
@php
$testimonials = [
    ['id'=>1,'name'=>'Alumni Name','role'=>'Alumni, B.Sc CS 2022',  'rating'=>5,'quote'=>'Grand University shaped my career in the best way possible.','status'=>'Active'],
    ['id'=>2,'name'=>'Alumni Name','role'=>'Alumni, MBA 2021',      'rating'=>5,'quote'=>'The faculty and facilities here are world-class.',            'status'=>'Active'],
    ['id'=>3,'name'=>'Student',   'role'=>'Current Student, B.Com', 'rating'=>4,'quote'=>'Great learning environment and supportive staff.',            'status'=>'Active'],
    ['id'=>4,'name'=>'Alumni Name','role'=>'Alumni, B.A Eng 2023',  'rating'=>5,'quote'=>'The best decision I made was choosing this university.',     'status'=>'Inactive'],
];
@endphp
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table>
        <thead><tr><th>#</th><th>Name</th><th>Role</th><th>Rating</th><th>Quote</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
        @foreach($testimonials as $t)
        <tr>
            <td class="text-gray-400">{{$t['id']}}</td>
            <td class="font-bold text-gray-900">{{$t['name']}}</td>
            <td class="text-gray-500 text-xs">{{$t['role']}}</td>
            <td class="font-bold text-amber-500">{{str_repeat('★',$t['rating'])}}</td>
            <td class="text-gray-500 text-xs" style="max-width:200px;">{{$t['quote']}}</td>
            <td><span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $t['status']==='Active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">{{$t['status']}}</span></td>
            <td><div class="flex gap-3"><a href="#" class="text-xs text-blue-600 font-semibold">Edit</a><a href="#" class="text-xs text-red-500 font-semibold">Delete</a></div></td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
