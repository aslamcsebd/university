@extends('layouts.academic')
@section('title', 'Book Return Due')
@section('heading', 'Book Return Due Report')
@section('content')
@php
$dues = [
    ['id'=>'ISS-003','member'=>'Carol White', 'type'=>'Student','book'=>'Database Systems',  'issued'=>'2023-12-20','due'=>'2024-01-03','days'=>18,'fine'=>'$18'],
    ['id'=>'ISS-007','member'=>'Tom Harris',  'type'=>'Student','book'=>'Operating Systems', 'issued'=>'2023-12-25','due'=>'2024-01-08','days'=>13,'fine'=>'$13'],
    ['id'=>'ISS-009','member'=>'Sara Lee',    'type'=>'Staff',  'book'=>'Computer Networks', 'issued'=>'2024-01-02','due'=>'2024-01-16','days'=>5, 'fine'=>'$5'],
    ['id'=>'ISS-011','member'=>'Mike Chen',   'type'=>'Student','book'=>'Algorithms Design', 'issued'=>'2024-01-05','due'=>'2024-01-19','days'=>2, 'fine'=>'$2'],
];
@endphp
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table>
        <thead><tr><th>Issue ID</th><th>Member</th><th>Type</th><th>Book</th><th>Issued</th><th>Due Date</th><th>Days Late</th><th>Fine</th></tr></thead>
        <tbody>
        @foreach($dues as $d)
        <tr>
            <td class="font-bold text-blue-600">{{$d['id']}}</td>
            <td class="font-semibold">{{$d['member']}}</td>
            <td><span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-50 text-blue-600">{{$d['type']}}</span></td>
            <td class="text-gray-500 text-xs">{{$d['book']}}</td>
            <td class="text-gray-500 text-xs">{{$d['issued']}}</td>
            <td class="text-red-500 font-semibold text-xs">{{$d['due']}}</td>
            <td class="text-center font-bold text-red-500">{{$d['days']}}</td>
            <td class="font-bold text-red-500">{{$d['fine']}}</td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
