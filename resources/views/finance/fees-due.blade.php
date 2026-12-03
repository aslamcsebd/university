@extends('layouts.academic')
@section('title', 'Fees Due')
@section('heading', 'Fees Due')
@section('content')
@php
$fees = [
    ['id'=>'STU-101','name'=>'Alice Johnson','course'=>'B.Sc CS',  'semester'=>'Sem 3','amount'=>'$1,200','due'=>'2024-02-15','status'=>'Overdue'],
    ['id'=>'STU-102','name'=>'Bob Smith',    'course'=>'B.Com',    'semester'=>'Sem 1','amount'=>'$900', 'due'=>'2024-03-01','status'=>'Pending'],
    ['id'=>'STU-103','name'=>'Carol White',  'course'=>'B.Sc CS',  'semester'=>'Sem 5','amount'=>'$1,200','due'=>'2024-03-10','status'=>'Pending'],
    ['id'=>'STU-104','name'=>'David Brown',  'course'=>'MBA',      'semester'=>'Sem 2','amount'=>'$2,500','due'=>'2024-01-20','status'=>'Overdue'],
    ['id'=>'STU-105','name'=>'Eva Green',    'course'=>'B.A Eng',  'semester'=>'Sem 4','amount'=>'$800', 'due'=>'2024-03-15','status'=>'Pending'],
];
@endphp
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table class="min-w-full divide-y divide-gray-100">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Student ID</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Student</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Course</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Semester</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Amount</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Due Date</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Status</th>
                <th class="row-action-heading px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
        @foreach($fees as $f)
        <tr class="hover:bg-gray-50">
            <td class="px-4 py-3 text-sm font-bold text-blue-600">{{$f['id']}}</td>
            <td class="px-4 py-3 text-sm font-semibold text-gray-900">{{$f['name']}}</td>
            <td class="px-4 py-3 text-sm text-gray-500">{{$f['course']}}</td>
            <td class="px-4 py-3 text-sm text-gray-500">{{$f['semester']}}</td>
            <td class="px-4 py-3 text-sm font-bold text-red-500">{{$f['amount']}}</td>
            <td class="px-4 py-3 text-xs text-gray-500">{{$f['due']}}</td>
            <td class="px-4 py-3">
                @if($f['status'] === 'Overdue')
                    <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-bold bg-red-100 text-red-800">{{$f['status']}}</span>
                @else
                    <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800">{{$f['status']}}</span>
                @endif
            </td>
            <td class="row-action-cell px-4 py-3">
                <x-row-action icon="payment" label="Collect" show-label href="#" />
            </td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
