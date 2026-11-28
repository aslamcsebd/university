@extends('layouts.academic')
@section('title', 'Assigned History')
@section('heading', 'Assigned History')
@section('content')
@php
$history = [
    ['id'=>'ASN-001','group'=>'B.Sc CS — Sem 3','type'=>'Tuition Fee','amount'=>'$1,200','students'=>42,'assigned_by'=>'Admin','date'=>'2024-01-05'],
    ['id'=>'ASN-002','group'=>'B.Com — Sem 1',  'type'=>'Tuition Fee','amount'=>'$900', 'students'=>38,'assigned_by'=>'Admin','date'=>'2024-01-05'],
    ['id'=>'ASN-003','group'=>'MBA — Sem 2',    'type'=>'Exam Fee',   'amount'=>'$300', 'students'=>25,'assigned_by'=>'Admin','date'=>'2024-01-10'],
    ['id'=>'ASN-004','group'=>'B.A Eng — Sem 4','type'=>'Library Fee','amount'=>'$150', 'students'=>30,'assigned_by'=>'Admin','date'=>'2024-01-12'],
    ['id'=>'ASN-005','group'=>'B.Sc CS — Sem 1','type'=>'Transport',  'amount'=>'$480', 'students'=>15,'assigned_by'=>'Admin','date'=>'2024-01-15'],
];
@endphp
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table class="min-w-full divide-y divide-gray-100">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">ID</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Group</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Fees Type</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Amount</th>
                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wide">Students</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Assigned By</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Date</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
        @foreach($history as $h)
        <tr class="hover:bg-gray-50">
            <td class="px-4 py-3 text-sm font-bold text-blue-600">{{$h['id']}}</td>
            <td class="px-4 py-3 text-sm font-semibold text-gray-900">{{$h['group']}}</td>
            <td class="px-4 py-3 text-sm text-gray-500">{{$h['type']}}</td>
            <td class="px-4 py-3 text-sm font-bold text-gray-900">{{$h['amount']}}</td>
            <td class="px-4 py-3 text-sm font-bold text-center">{{$h['students']}}</td>
            <td class="px-4 py-3 text-sm text-gray-500">{{$h['assigned_by']}}</td>
            <td class="px-4 py-3 text-xs text-gray-500">{{$h['date']}}</td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
