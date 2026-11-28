@extends('layouts.academic')
@section('title', 'Payroll Reports')
@section('heading', 'Payroll Reports')
@section('header-actions')
    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">⬇ Export</a>
@endsection
@section('content')
@php
$months = [
    ['month'=>'July 2025',    'staff'=>24,'total'=>22150,'paid'=>18500,'pending'=>3650],
    ['month'=>'June 2025',    'staff'=>24,'total'=>22150,'paid'=>22150,'pending'=>0],
    ['month'=>'May 2025',     'staff'=>23,'total'=>21500,'paid'=>21500,'pending'=>0],
    ['month'=>'April 2025',   'staff'=>23,'total'=>21500,'paid'=>21500,'pending'=>0],
    ['month'=>'March 2025',   'staff'=>22,'total'=>20800,'paid'=>20800,'pending'=>0],
];
@endphp
<div class="grid grid-cols-3 gap-4 mb-6">
    <x-stat-card value="$107,450" label="Total Paid (2025)" symbol="💰" accent="text-gray-900" />
    <x-stat-card value="$3,650" label="Pending" symbol="⏳" accent="text-gray-900" />
    <x-stat-card value="$21,490" label="Avg Monthly" symbol="📊" accent="text-gray-900" />
</div>
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table>
        <thead><tr><th>Month</th><th>Staff Count</th><th>Total Payroll</th><th>Paid</th><th>Pending</th><th>Status</th><th class="row-action-heading">Actions</th></tr></thead>
        <tbody>
        @foreach($months as $m)
        <tr>
            <td class="font-bold text-gray-900">{{$m['month']}}</td>
            <td class="text-center">{{$m['staff']}}</td>
            <td class="font-semibold">${{number_format($m['total'])}}</td>
            <td class="font-semibold text-green-600">${{number_format($m['paid'])}}</td>
            <td class="font-semibold {{ $m['pending']>0 ? 'text-red-500' : 'text-gray-400' }}">${{number_format($m['pending'])}}</td>
            <td><span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $m['pending']==0 ? 'bg-green-100 text-green-800' : 'bg-amber-100 text-amber-800' }}">{{$m['pending']==0?'Complete':'Partial'}}</span></td>
            <td class="row-action-cell"><x-row-action icon="view" label="View" href="#" /></td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
