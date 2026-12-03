@extends('layouts.academic')
@section('title', 'Fees Types')
@section('heading', 'Fees Types')
@section('header-actions')
    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">+ Add Type</a>
@endsection
@section('content')
@php
$types = [
    ['id'=>1,'name'=>'Tuition Fee',  'description'=>'Semester tuition charges',    'amount'=>'$1,200','frequency'=>'Per Semester','status'=>'Active'],
    ['id'=>2,'name'=>'Exam Fee',     'description'=>'Examination registration fee', 'amount'=>'$200', 'frequency'=>'Per Exam',    'status'=>'Active'],
    ['id'=>3,'name'=>'Library Fee',  'description'=>'Library access and services',  'amount'=>'$150', 'frequency'=>'Per Year',    'status'=>'Active'],
    ['id'=>4,'name'=>'Transport Fee','description'=>'Bus/van transport service',    'amount'=>'$480', 'frequency'=>'Per Year',    'status'=>'Active'],
    ['id'=>5,'name'=>'Hostel Fee',   'description'=>'Hostel accommodation charges', 'amount'=>'$3,600','frequency'=>'Per Year',   'status'=>'Active'],
    ['id'=>6,'name'=>'Lab Fee',      'description'=>'Laboratory usage charges',     'amount'=>'$100', 'frequency'=>'Per Semester','status'=>'Inactive'],
];
@endphp
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table class="min-w-full divide-y divide-gray-100">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Fee Type</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Description</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Amount</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Frequency</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Status</th>
                <th class="row-action-heading px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
        @foreach($types as $t)
        <tr class="hover:bg-gray-50">
            <td class="px-4 py-3 text-sm font-bold text-gray-900">{{$t['name']}}</td>
            <td class="px-4 py-3 text-xs text-gray-500">{{$t['description']}}</td>
            <td class="px-4 py-3 text-sm font-bold text-gray-900">{{$t['amount']}}</td>
            <td class="px-4 py-3 text-sm text-gray-500">{{$t['frequency']}}</td>
            <td class="px-4 py-3">
                @if($t['status'] === 'Active')
                    <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">{{$t['status']}}</span>
                @else
                    <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-bold bg-red-100 text-red-800">{{$t['status']}}</span>
                @endif
            </td>
            <td class="row-action-cell px-4 py-3">
                <div class="row-actions">
                    <x-row-action icon="edit" label="Edit" href="#" />
                    <x-row-action icon="delete" label="Delete" href="#" />
                </div>
            </td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
