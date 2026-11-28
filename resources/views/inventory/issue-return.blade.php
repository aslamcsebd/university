@extends('layouts.academic')
@section('title', 'Issue & Return')
@section('heading', 'Inventory — Issue & Return')
@section('content')
@php
$records = [
    ['id'=>'INV-I001','person'=>'Mr. Adams',    'item'=>'Laptop',    'qty'=>1,'issued'=>'2024-01-10','due'=>'2024-01-24','status'=>'Issued',  'condition'=>'Good'],
    ['id'=>'INV-I002','person'=>'Ms. Rivera',   'item'=>'Projector', 'qty'=>1,'issued'=>'2024-01-12','due'=>'2024-01-19','status'=>'Returned','condition'=>'Good'],
    ['id'=>'INV-I003','person'=>'Alice Johnson', 'item'=>'Calculator','qty'=>2,'issued'=>'2024-01-08','due'=>'2024-01-15','status'=>'Overdue', 'condition'=>'—'],
    ['id'=>'INV-I004','person'=>'Mr. Hassan',   'item'=>'Whiteboard','qty'=>1,'issued'=>'2024-01-15','due'=>'2024-01-29','status'=>'Issued',  'condition'=>'Good'],
];
@endphp
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table>
        <thead><tr><th>ID</th><th>Person</th><th>Item</th><th>Qty</th><th>Issued</th><th>Due</th><th>Status</th><th>Condition</th><th class="row-action-heading">Actions</th></tr></thead>
        <tbody>
        @foreach($records as $r)
        @php $colors=['Issued'=>'bg-blue-100 text-blue-700','Returned'=>'bg-green-100 text-green-700','Overdue'=>'bg-red-100 text-red-700']; @endphp
        <tr>
            <td class="font-bold text-blue-600">{{$r['id']}}</td>
            <td class="font-semibold text-gray-900">{{$r['person']}}</td>
            <td class="text-gray-500">{{$r['item']}}</td>
            <td class="text-center font-bold text-gray-900">{{$r['qty']}}</td>
            <td class="text-gray-500 text-xs">{{$r['issued']}}</td>
            <td class="text-gray-500 text-xs">{{$r['due']}}</td>
            <td><span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $colors[$r['status']] ?? 'bg-gray-100 text-gray-600' }}">{{$r['status']}}</span></td>
            <td class="text-gray-500 text-xs">{{$r['condition']}}</td>
            <td class="row-action-cell"><x-row-action icon="return" label="Return" show-label href="#" /></td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
