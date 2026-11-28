@extends('layouts.academic')
@section('title', 'Payrolls')
@section('heading', 'Payrolls')
@section('header-actions')
    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">+ Generate Payroll</a>
@endsection
@section('content')
@php
$payrolls = [
    ['id'=>'PAY-001','name'=>'Dr. Mitchell',  'designation'=>'Professor',     'basic'=>5000,'allowance'=>800,'deduction'=>300,'net'=>5500,'month'=>'July 2025','status'=>'Paid'],
    ['id'=>'PAY-002','name'=>'Prof. Okafor',  'designation'=>'Assoc. Prof',   'basic'=>4200,'allowance'=>600,'deduction'=>250,'net'=>4550,'month'=>'July 2025','status'=>'Paid'],
    ['id'=>'PAY-003','name'=>'Dr. Nair',      'designation'=>'Lecturer',      'basic'=>3500,'allowance'=>500,'deduction'=>200,'net'=>3800,'month'=>'July 2025','status'=>'Pending'],
    ['id'=>'PAY-004','name'=>'Dr. Yusuf',     'designation'=>'Professor',     'basic'=>5000,'allowance'=>800,'deduction'=>300,'net'=>5500,'month'=>'July 2025','status'=>'Paid'],
    ['id'=>'PAY-005','name'=>'Mr. Hargreaves','designation'=>'Lecturer',      'basic'=>3500,'allowance'=>500,'deduction'=>200,'net'=>3800,'month'=>'July 2025','status'=>'Pending'],
];
@endphp
<div class="grid grid-cols-4 gap-4 mb-6">
    <x-stat-card value="$22,150" label="Total Payroll" symbol="💰" accent="text-gray-900" />
    <x-stat-card value="3" label="Paid" symbol="✅" accent="text-gray-900" />
    <x-stat-card value="2" label="Pending" symbol="⏳" accent="text-gray-900" />
    <x-stat-card value="July 2025" label="Month" symbol="📅" accent="text-gray-900" />
</div>
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table>
        <thead><tr><th>ID</th><th>Name</th><th>Designation</th><th>Basic</th><th>Allowance</th><th>Deduction</th><th>Net Pay</th><th>Status</th><th class="row-action-heading">Actions</th></tr></thead>
        <tbody>
        @foreach($payrolls as $p)
        <tr>
            <td class="font-bold text-blue-600">{{$p['id']}}</td>
            <td class="font-semibold">{{$p['name']}}</td>
            <td class="text-gray-500">{{$p['designation']}}</td>
            <td class="text-gray-500">${{number_format($p['basic'])}}</td>
            <td class="font-semibold text-green-600">+${{number_format($p['allowance'])}}</td>
            <td class="font-semibold text-red-500">-${{number_format($p['deduction'])}}</td>
            <td class="font-extrabold text-gray-900">${{number_format($p['net'])}}</td>
            <td><span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $p['status']==='Paid' ? 'bg-green-100 text-green-800' : 'bg-amber-100 text-amber-800' }}">{{$p['status']}}</span></td>
            <td class="row-action-cell"><x-row-action icon="print" label="Slip" show-label href="#" /></td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
