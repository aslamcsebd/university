@extends('layouts.academic')
@section('title', 'Expense List')
@section('heading', 'Expense List')
@section('header-actions')
    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">+ Add Expense</a>
@endsection
@section('content')
@php
$expenses = [
    ['id'=>'EXP-001','title'=>'Staff Salaries — Jan', 'category'=>'Salary',      'amount'=>'$32,000','date'=>'2024-01-31','note'=>'Monthly payroll'],
    ['id'=>'EXP-002','title'=>'Electricity Bill',     'category'=>'Utilities',   'amount'=>'$2,400', 'date'=>'2024-01-28','note'=>'January'],
    ['id'=>'EXP-003','title'=>'Lab Equipment',        'category'=>'Equipment',   'amount'=>'$5,800', 'date'=>'2024-01-15','note'=>'New purchase'],
    ['id'=>'EXP-004','title'=>'Maintenance',          'category'=>'Maintenance', 'amount'=>'$1,200', 'date'=>'2024-01-20','note'=>'Building repair'],
    ['id'=>'EXP-005','title'=>'Stationery',           'category'=>'Supplies',    'amount'=>'$450',   'date'=>'2024-01-10','note'=>'Office supplies'],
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
        @foreach($expenses as $e)
        <tr class="hover:bg-gray-50">
            <td class="px-4 py-3 text-sm font-bold text-blue-600">{{$e['id']}}</td>
            <td class="px-4 py-3 text-sm font-semibold text-gray-900">{{$e['title']}}</td>
            <td class="px-4 py-3">
                <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-bold bg-red-100 text-red-800">{{$e['category']}}</span>
            </td>
            <td class="px-4 py-3 text-sm font-bold text-red-500">{{$e['amount']}}</td>
            <td class="px-4 py-3 text-xs text-gray-500">{{$e['date']}}</td>
            <td class="px-4 py-3 text-xs text-gray-500">{{$e['note']}}</td>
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
