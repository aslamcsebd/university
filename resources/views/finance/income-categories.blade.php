@extends('layouts.academic')
@section('title', 'Income Categories')
@section('heading', 'Income Categories')
@section('header-actions')
    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">+ Add Category</a>
@endsection
@section('content')
@php
$cats = [
    ['id'=>1,'name'=>'Fees',       'description'=>'Student fee collections',    'count'=>12,'status'=>'Active'],
    ['id'=>2,'name'=>'Rent',       'description'=>'Property and space rentals',  'count'=>3, 'status'=>'Active'],
    ['id'=>3,'name'=>'Donation',   'description'=>'Donations and grants',        'count'=>5, 'status'=>'Active'],
    ['id'=>4,'name'=>'Transport',  'description'=>'Transport fee income',        'count'=>4, 'status'=>'Active'],
    ['id'=>5,'name'=>'Hostel',     'description'=>'Hostel accommodation income', 'count'=>6, 'status'=>'Active'],
    ['id'=>6,'name'=>'Miscellaneous','description'=>'Other income sources',      'count'=>2, 'status'=>'Active'],
];
@endphp
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table class="min-w-full divide-y divide-gray-100">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">#</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Name</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Description</th>
                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wide">Records</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Status</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Action</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
        @foreach($cats as $c)
        <tr class="hover:bg-gray-50">
            <td class="px-4 py-3 text-sm text-gray-500">{{$c['id']}}</td>
            <td class="px-4 py-3 text-sm font-bold text-gray-900">{{$c['name']}}</td>
            <td class="px-4 py-3 text-xs text-gray-500">{{$c['description']}}</td>
            <td class="px-4 py-3 text-sm font-bold text-center">{{$c['count']}}</td>
            <td class="px-4 py-3">
                <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">{{$c['status']}}</span>
            </td>
            <td class="px-4 py-3">
                <div class="flex items-center gap-3">
                    <a href="#" class="text-xs font-semibold text-blue-600 hover:text-blue-800">Edit</a>
                    <a href="#" class="text-xs font-semibold text-red-500 hover:text-red-700">Delete</a>
                </div>
            </td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
