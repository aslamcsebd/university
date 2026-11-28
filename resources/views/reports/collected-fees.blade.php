@extends('layouts.academic')
@section('title', 'Collected Fees')
@section('heading', 'Collected Fees Report')
@section('content')
@php
$records = [
    ['type'=>'Tuition Fee','collected'=>'$48,000','pending'=>'$6,000','total'=>'$54,000','pct'=>'89%'],
    ['type'=>'Exam Fee',   'collected'=>'$8,000', 'pending'=>'$2,000','total'=>'$10,000','pct'=>'80%'],
    ['type'=>'Library Fee','collected'=>'$4,500', 'pending'=>'$1,500','total'=>'$6,000', 'pct'=>'75%'],
    ['type'=>'Transport',  'collected'=>'$7,200', 'pending'=>'$2,400','total'=>'$9,600', 'pct'=>'75%'],
    ['type'=>'Hostel',     'collected'=>'$2,000', 'pending'=>'$500',  'total'=>'$2,500', 'pct'=>'80%'],
];
@endphp
<div class="grid grid-cols-4 gap-4 mb-6">
    <x-stat-card value="$69,700" label="Total Collected" symbol="💰" accent="text-gray-900" />
    <x-stat-card value="$12,400" label="Pending" symbol="⏳" accent="text-gray-900" />
    <x-stat-card value="$4,800" label="Overdue" symbol="⚠️" accent="text-gray-900" />
    <x-stat-card value="$18,200" label="This Month" symbol="📅" accent="text-gray-900" />
</div>
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table>
        <thead><tr><th>Fee Type</th><th>Collected</th><th>Pending</th><th>Total</th><th>Collection %</th></tr></thead>
        <tbody>
        @foreach($records as $r)
        <tr>
            <td class="font-semibold">{{$r['type']}}</td>
            <td class="font-bold text-green-600">{{$r['collected']}}</td>
            <td class="font-bold text-red-500">{{$r['pending']}}</td>
            <td class="font-bold">{{$r['total']}}</td>
            <td class="font-bold text-blue-600">{{$r['pct']}}</td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
