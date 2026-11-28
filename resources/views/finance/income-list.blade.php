@extends('layouts.academic')
@section('title', 'Income List')
@section('heading', 'Income List')
@section('header-actions')
    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">+ Add Income</a>
@endsection
@section('content')
@php
$incomes = [
    ['id'=>'INC-001','title'=>'Tuition Fees — Jan','category'=>'Fees',      'amount'=>'$48,000','date'=>'2024-01-31','note'=>'January batch'],
    ['id'=>'INC-002','title'=>'Exam Fees',          'category'=>'Fees',      'amount'=>'$8,000', 'date'=>'2024-01-20','note'=>'Mid-term'],
    ['id'=>'INC-003','title'=>'Canteen Rent',        'category'=>'Rent',      'amount'=>'$1,500', 'date'=>'2024-01-05','note'=>'Monthly'],
    ['id'=>'INC-004','title'=>'Donation — Alumni',   'category'=>'Donation',  'amount'=>'$5,000', 'date'=>'2024-01-18','note'=>'Annual fund'],
    ['id'=>'INC-005','title'=>'Transport Fees',      'category'=>'Transport', 'amount'=>'$7,200', 'date'=>'2024-01-31','note'=>'January'],
];
@endphp
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table class="min-w-full divide-y divide-gray-100">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">ID</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Title</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Category</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Amount</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Date</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Note</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Action</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
        @foreach($incomes as $i)
        <tr class="hover:bg-gray-50">
            <td class="px-4 py-3 text-sm font-bold text-blue-600">{{$i['id']}}</td>
            <td class="px-4 py-3 text-sm font-semibold text-gray-900">{{$i['title']}}</td>
            <td class="px-4 py-3">
                <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">{{$i['category']}}</span>
            </td>
            <td class="px-4 py-3 text-sm font-bold text-green-600">{{$i['amount']}}</td>
            <td class="px-4 py-3 text-xs text-gray-500">{{$i['date']}}</td>
            <td class="px-4 py-3 text-xs text-gray-500">{{$i['note']}}</td>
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
