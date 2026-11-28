@extends('layouts.academic')
@section('title', 'Fees Discounts')
@section('heading', 'Fees Discounts')
@section('header-actions')
    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">+ Add Discount</a>
@endsection
@section('content')
@php
$discounts = [
    ['id'=>1,'name'=>'Merit Scholarship',  'type'=>'Percentage','value'=>'25%', 'applicable'=>'Tuition Fee','status'=>'Active'],
    ['id'=>2,'name'=>'Need-Based Aid',     'type'=>'Percentage','value'=>'50%', 'applicable'=>'Tuition Fee','status'=>'Active'],
    ['id'=>3,'name'=>'Staff Ward',         'type'=>'Percentage','value'=>'100%','applicable'=>'All Fees',   'status'=>'Active'],
    ['id'=>4,'name'=>'Early Payment',      'type'=>'Fixed',     'value'=>'$50', 'applicable'=>'Tuition Fee','status'=>'Active'],
    ['id'=>5,'name'=>'Sibling Discount',   'type'=>'Percentage','value'=>'10%', 'applicable'=>'Tuition Fee','status'=>'Inactive'],
];
@endphp
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table class="min-w-full divide-y divide-gray-100">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">#</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Name</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Type</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Value</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Applicable On</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Status</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Action</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
        @foreach($discounts as $d)
        <tr class="hover:bg-gray-50">
            <td class="px-4 py-3 text-sm text-gray-500">{{$d['id']}}</td>
            <td class="px-4 py-3 text-sm font-bold text-gray-900">{{$d['name']}}</td>
            <td class="px-4 py-3">
                <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-bold bg-indigo-100 text-indigo-700">{{$d['type']}}</span>
            </td>
            <td class="px-4 py-3 text-sm font-bold text-green-600">{{$d['value']}}</td>
            <td class="px-4 py-3 text-sm text-gray-500">{{$d['applicable']}}</td>
            <td class="px-4 py-3">
                @if($d['status'] === 'Active')
                    <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">{{$d['status']}}</span>
                @else
                    <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-bold bg-red-100 text-red-800">{{$d['status']}}</span>
                @endif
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
