@extends('layouts.academic')
@section('title', 'Batches')
@section('heading', 'Batches')
@section('header-actions')
    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">+ Add Batch</a>
@endsection
@section('content')
@php
$batches = [
    ['id'=>'BAT-001','name'=>'Batch 2025-2028','program'=>'B.Sc CS',    'start'=>'Sep 2025','end'=>'Jun 2028','students'=>85,'status'=>'Upcoming'],
    ['id'=>'BAT-002','name'=>'Batch 2024-2027','program'=>'B.Sc CS',    'start'=>'Sep 2024','end'=>'Jun 2027','students'=>92,'status'=>'Active'],
    ['id'=>'BAT-003','name'=>'Batch 2023-2026','program'=>'B.Sc CS',    'start'=>'Sep 2023','end'=>'Jun 2026','students'=>88,'status'=>'Active'],
    ['id'=>'BAT-004','name'=>'Batch 2022-2025','program'=>'B.Sc CS',    'start'=>'Sep 2022','end'=>'Jun 2025','students'=>76,'status'=>'Graduating'],
    ['id'=>'BAT-005','name'=>'Batch 2024-2027','program'=>'B.E Civil',  'start'=>'Sep 2024','end'=>'Jun 2028','students'=>110,'status'=>'Active'],
];
@endphp
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table>
        <thead><tr><th>Batch Code</th><th>Batch Name</th><th>Program</th><th>Start</th><th>End</th><th>Students</th><th>Status</th><th class="row-action-heading">Actions</th></tr></thead>
        <tbody>
        @foreach($batches as $b)
        @php $colors=['Active'=>'bg-green-100 text-green-700','Upcoming'=>'bg-blue-100 text-blue-700','Graduating'=>'bg-amber-100 text-amber-700']; @endphp
        <tr>
            <td class="font-bold text-blue-600">{{$b['id']}}</td>
            <td class="font-semibold text-gray-900">{{$b['name']}}</td>
            <td class="text-gray-500">{{$b['program']}}</td>
            <td class="text-gray-500">{{$b['start']}}</td>
            <td class="text-gray-500">{{$b['end']}}</td>
            <td class="text-center font-bold text-gray-900">{{$b['students']}}</td>
            <td><span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $colors[$b['status']] ?? 'bg-gray-100 text-gray-600' }}">{{$b['status']}}</span></td>
            <td class="row-action-cell"><div class="row-actions"><x-row-action icon="edit" label="Edit" href="#" /><x-row-action icon="delete" label="Delete" href="#" /></div></td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
