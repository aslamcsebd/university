@extends('layouts.academic')
@section('title', 'Library History')
@section('heading', 'Library History Report')
@section('content')
@php
$records = [
    ['id'=>'ISS-001','member'=>'Alice Johnson','book'=>'Introduction to Algorithms','issued'=>'2024-01-05','returned'=>'2024-01-18','fine'=>'$0',  'status'=>'Returned'],
    ['id'=>'ISS-002','member'=>'Bob Smith',    'book'=>'Data Structures',           'issued'=>'2024-01-08','returned'=>'—',         'fine'=>'$0',  'status'=>'Issued'],
    ['id'=>'ISS-003','member'=>'Carol White',  'book'=>'Database Systems',          'issued'=>'2023-12-20','returned'=>'—',         'fine'=>'$18', 'status'=>'Overdue'],
    ['id'=>'ISS-004','member'=>'Mr. Adams',    'book'=>'Operating Systems',         'issued'=>'2024-01-10','returned'=>'2024-01-22','fine'=>'$0',  'status'=>'Returned'],
    ['id'=>'ISS-005','member'=>'David Brown',  'book'=>'Computer Networks',         'issued'=>'2024-01-12','returned'=>'—',         'fine'=>'$0',  'status'=>'Issued'],
];
$colors = ['Returned'=>'bg-green-100 text-green-800','Issued'=>'bg-blue-100 text-blue-800','Overdue'=>'bg-red-100 text-red-800'];
@endphp
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table>
        <thead><tr><th>ID</th><th>Member</th><th>Book</th><th>Issued</th><th>Returned</th><th>Fine</th><th>Status</th></tr></thead>
        <tbody>
        @foreach($records as $r)
        <tr>
            <td class="font-bold text-blue-600">{{$r['id']}}</td>
            <td class="font-semibold">{{$r['member']}}</td>
            <td class="text-gray-500 text-xs">{{$r['book']}}</td>
            <td class="text-gray-500 text-xs">{{$r['issued']}}</td>
            <td class="text-gray-500 text-xs">{{$r['returned']}}</td>
            <td class="font-bold {{ $r['fine']==='$0' ? 'text-gray-500' : 'text-red-500' }}">{{$r['fine']}}</td>
            <td><span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{$colors[$r['status']]}}">{{$r['status']}}</span></td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
