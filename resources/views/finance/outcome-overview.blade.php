@extends('layouts.academic')
@section('title', 'Outcome Overview')
@section('heading', 'Outcome Overview')
@section('content')
@php
$stats = [
    ['label'=>'Total Income',  'value'=>'$69,700','icon'=>'💰'],
    ['label'=>'Total Expense', 'value'=>'$41,850','icon'=>'💸'],
    ['label'=>'Net Balance',   'value'=>'$27,850','icon'=>'📊'],
    ['label'=>'This Month',    'value'=>'$5,200', 'icon'=>'📅'],
];
$monthly = [
    ['month'=>'Sep','income'=>'$62,000','expense'=>'$38,000','net'=>'$24,000'],
    ['month'=>'Oct','income'=>'$64,500','expense'=>'$39,500','net'=>'$25,000'],
    ['month'=>'Nov','income'=>'$61,000','expense'=>'$40,000','net'=>'$21,000'],
    ['month'=>'Dec','income'=>'$58,000','expense'=>'$37,000','net'=>'$21,000'],
    ['month'=>'Jan','income'=>'$69,700','expense'=>'$41,850','net'=>'$27,850'],
];
@endphp
<div class="grid grid-cols-4 gap-4 mb-6">
    @foreach($stats as $s)
    <x-stat-card :value="$s['value']" :label="$s['label']" :symbol="$s['icon']" accent="text-gray-900" />
    @endforeach
</div>
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <div class="px-5 py-4 font-bold text-sm text-gray-900 border-b border-gray-100">Monthly Summary</div>
    <table class="min-w-full divide-y divide-gray-100">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Month</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Income</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Expense</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Net Balance</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
        @foreach($monthly as $m)
        <tr class="hover:bg-gray-50">
            <td class="px-4 py-3 text-sm font-bold text-gray-900">{{$m['month']}}</td>
            <td class="px-4 py-3 text-sm font-bold text-green-600">{{$m['income']}}</td>
            <td class="px-4 py-3 text-sm font-bold text-red-500">{{$m['expense']}}</td>
            <td class="px-4 py-3 text-sm font-bold text-blue-600">{{$m['net']}}</td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
