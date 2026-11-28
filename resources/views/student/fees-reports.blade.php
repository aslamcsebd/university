@extends('layouts.academic')
@section('title', 'Fees Reports')
@section('heading', 'Fees Reports')
@section('header-actions')
    <span class="text-xs text-gray-400 px-2 py-1.5">Semester 1 · 2025</span>
    <a href="#" class="inline-flex items-center gap-2 px-3 py-1.5 border border-blue-500 text-blue-600 rounded-lg text-xs font-semibold hover:bg-blue-50">⬇ Download Receipt</a>
@endsection
@section('content')
@php
$feeItems = [
    ['label'=>'Tuition Fee',    'amount'=>800,'due'=>'Jul 31, 2025','status'=>'Partial','paid'=>600],
    ['label'=>'Library Fee',    'amount'=>50, 'due'=>'Jul 31, 2025','status'=>'Paid',   'paid'=>50],
    ['label'=>'Lab Fee',        'amount'=>120,'due'=>'Jul 31, 2025','status'=>'Paid',   'paid'=>120],
    ['label'=>'Sports Fee',     'amount'=>30, 'due'=>'Jul 31, 2025','status'=>'Unpaid', 'paid'=>0],
    ['label'=>'Exam Fee',       'amount'=>80, 'due'=>'Aug 15, 2025','status'=>'Unpaid', 'paid'=>0],
    ['label'=>'Student ID Card','amount'=>20, 'due'=>'Jul 31, 2025','status'=>'Paid',   'paid'=>20],
];
$transactions = [
    ['id'=>'TXN-001','date'=>'Jan 15, 2025','method'=>'Online','amount'=>400,'desc'=>'Tuition Fee — Partial','status'=>'Success'],
    ['id'=>'TXN-002','date'=>'Feb 02, 2025','method'=>'Cash',  'amount'=>50, 'desc'=>'Library Fee','status'=>'Success'],
    ['id'=>'TXN-003','date'=>'Feb 02, 2025','method'=>'Cash',  'amount'=>120,'desc'=>'Lab Fee','status'=>'Success'],
    ['id'=>'TXN-004','date'=>'Feb 02, 2025','method'=>'Cash',  'amount'=>20, 'desc'=>'Student ID Card','status'=>'Success'],
    ['id'=>'TXN-005','date'=>'Mar 10, 2025','method'=>'Online','amount'=>200,'desc'=>'Tuition Fee — Partial','status'=>'Success'],
    ['id'=>'TXN-006','date'=>'Apr 05, 2025','method'=>'Online','amount'=>100,'desc'=>'Tuition Fee — Attempt','status'=>'Failed'],
];
$totalFees=array_sum(array_column($feeItems,'amount'));
$totalPaid=array_sum(array_column($feeItems,'paid'));
$totalDue=$totalFees-$totalPaid;
$paidPct=round($totalPaid/$totalFees*100);
@endphp
<div class="grid grid-cols-4 gap-4 mb-6">
    @foreach([['Total Fees','$'.$totalFees,'💰'],['Amount Paid','$'.$totalPaid.' ('.$paidPct.'%)','✅'],['Amount Due','$'.$totalDue,'⚠'],['Transactions',count($transactions),'🧾']] as $s)
    <x-stat-card :value="$s[1]" :label="$s[0]" :symbol="$s[2]" accent="text-gray-900" />
    @endforeach
</div>

<div class="bg-white rounded-xl border border-gray-200 overflow-hidden mb-5">
    <div class="px-5 py-3 border-b border-gray-200"><span class="font-semibold text-gray-900 text-sm">💳 Fee Breakdown</span></div>
    <table>
        <thead><tr><th>Fee Item</th><th>Amount</th><th>Paid</th><th>Due</th><th>Deadline</th><th>Status</th></tr></thead>
        <tbody>
        @foreach($feeItems as $item)
        @php $statusClasses=['Paid'=>'bg-green-100 text-green-700','Partial'=>'bg-amber-100 text-amber-700','Unpaid'=>'bg-red-100 text-red-700']; @endphp
        <tr>
            <td class="font-semibold text-gray-900">{{$item['label']}}</td>
            <td class="font-bold text-gray-900">${{$item['amount']}}</td>
            <td class="font-semibold text-green-600">${{$item['paid']}}</td>
            <td class="font-semibold {{ ($item['amount']-$item['paid'])>0 ? 'text-red-500' : 'text-gray-400' }}">${{$item['amount']-$item['paid']}}</td>
            <td class="text-gray-500 text-xs">{{$item['due']}}</td>
            <td><span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $statusClasses[$item['status']] }}">{{$item['status']}}</span></td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>

<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <div class="px-5 py-3 border-b border-gray-200"><span class="font-semibold text-gray-900 text-sm">🧾 Transaction History</span></div>
    <table>
        <thead><tr><th>TXN ID</th><th>Date</th><th>Method</th><th>Description</th><th>Amount</th><th>Status</th></tr></thead>
        <tbody>
        @foreach($transactions as $t)
        @php $methodClasses=['Online'=>'bg-blue-100 text-blue-700','Cash'=>'bg-green-100 text-green-700']; @endphp
        <tr>
            <td class="font-bold text-blue-600 text-xs">{{$t['id']}}</td>
            <td class="text-gray-500 text-xs">{{$t['date']}}</td>
            <td><span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $methodClasses[$t['method']] ?? 'bg-gray-100 text-gray-600' }}">{{$t['method']}}</span></td>
            <td class="text-gray-500 text-xs">{{$t['desc']}}</td>
            <td class="font-bold text-gray-900">${{$t['amount']}}</td>
            <td><span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $t['status']==='Success' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">{{$t['status']}}</span></td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
