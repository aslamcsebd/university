@extends('layouts.academic')
@section('title', 'Inventory History')
@section('heading', 'Inventory History Report')
@section('content')
@php
$records = [
    ['id'=>'INV-I001','person'=>'Mr. Adams',   'item'=>'Laptop',    'qty'=>1,'issued'=>'2024-01-10','returned'=>'—',         'status'=>'Issued'],
    ['id'=>'INV-I002','person'=>'Ms. Rivera',  'item'=>'Projector', 'qty'=>1,'issued'=>'2024-01-12','returned'=>'2024-01-19','status'=>'Returned'],
    ['id'=>'INV-I003','person'=>'Alice Johnson','item'=>'Calculator','qty'=>2,'issued'=>'2024-01-08','returned'=>'—',         'status'=>'Overdue'],
    ['id'=>'INV-I004','person'=>'Mr. Hassan',  'item'=>'Whiteboard','qty'=>1,'issued'=>'2024-01-15','returned'=>'—',         'status'=>'Issued'],
    ['id'=>'INV-I005','person'=>'Bob Smith',   'item'=>'Lab Coat',  'qty'=>1,'issued'=>'2024-01-05','returned'=>'2024-01-20','status'=>'Returned'],
];
$colors = ['Issued'=>'bg-blue-100 text-blue-800','Returned'=>'bg-green-100 text-green-800','Overdue'=>'bg-red-100 text-red-800'];
@endphp
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table>
        <thead><tr><th>ID</th><th>Person</th><th>Item</th><th>Qty</th><th>Issued</th><th>Returned</th><th>Status</th></tr></thead>
        <tbody>
        @foreach($records as $r)
        <tr>
            <td class="font-bold text-blue-600">{{$r['id']}}</td>
            <td class="font-semibold">{{$r['person']}}</td>
            <td class="text-gray-500">{{$r['item']}}</td>
            <td class="text-center font-bold">{{$r['qty']}}</td>
            <td class="text-gray-500 text-xs">{{$r['issued']}}</td>
            <td class="text-gray-500 text-xs">{{$r['returned']}}</td>
            <td><span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{$colors[$r['status']]}}">{{$r['status']}}</span></td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
