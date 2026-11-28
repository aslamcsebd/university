@extends('layouts.academic')
@section('title', 'Fees Reports')
@section('heading', 'Fees Reports')
@section('content')
@php
$records = [
    ['id'=>'INV-001','student'=>'Alice Johnson','type'=>'Tuition Fee','amount'=>'$1,200','paid'=>'$1,200','balance'=>'$0',   'date'=>'2024-01-10','status'=>'Paid'],
    ['id'=>'INV-002','student'=>'Bob Smith',    'type'=>'Exam Fee',   'amount'=>'$200', 'paid'=>'$200', 'balance'=>'$0',   'date'=>'2024-01-12','status'=>'Paid'],
    ['id'=>'INV-003','student'=>'Carol White',  'type'=>'Tuition Fee','amount'=>'$1,200','paid'=>'$600','balance'=>'$600', 'date'=>'2024-01-15','status'=>'Partial'],
    ['id'=>'INV-004','student'=>'David Brown',  'type'=>'Library Fee','amount'=>'$150', 'paid'=>'$0',  'balance'=>'$150', 'date'=>'2024-01-20','status'=>'Unpaid'],
    ['id'=>'INV-005','student'=>'Eva Green',    'type'=>'Transport',  'amount'=>'$480', 'paid'=>'$480','balance'=>'$0',   'date'=>'2024-01-22','status'=>'Paid'],
];
$colors = ['Paid'=>['#d1fae5','#065f46'],'Partial'=>['#fef3c7','#92400e'],'Unpaid'=>['#fee2e2','#991b1b']];
@endphp
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table class="min-w-full divide-y divide-gray-100">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Invoice</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Student</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Type</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Amount</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Paid</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Balance</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Date</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Status</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
        @foreach($records as $r)
        <tr class="hover:bg-gray-50">
            <td class="px-4 py-3 text-sm font-bold text-blue-600">{{$r['id']}}</td>
            <td class="px-4 py-3 text-sm font-semibold text-gray-900">{{$r['student']}}</td>
            <td class="px-4 py-3 text-sm text-gray-500">{{$r['type']}}</td>
            <td class="px-4 py-3 text-sm font-bold text-gray-900">{{$r['amount']}}</td>
            <td class="px-4 py-3 text-sm font-bold text-green-600">{{$r['paid']}}</td>
            <td class="px-4 py-3 text-sm font-bold text-red-500">{{$r['balance']}}</td>
            <td class="px-4 py-3 text-xs text-gray-500">{{$r['date']}}</td>
            <td class="px-4 py-3">
                @if($r['status'] === 'Paid')
                    <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">{{$r['status']}}</span>
                @elseif($r['status'] === 'Partial')
                    <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800">{{$r['status']}}</span>
                @else
                    <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-bold bg-red-100 text-red-800">{{$r['status']}}</span>
                @endif
            </td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
