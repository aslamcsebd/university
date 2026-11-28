@extends('layouts.academic')
@section('title', 'Total Income')
@section('heading', 'Total Income Report')
@section('content')
@php
$monthly = [
    ['month'=>'Aug 2023','fees'=>'$58,000','rent'=>'$1,500','donation'=>'$2,000','other'=>'$1,200','total'=>'$62,700'],
    ['month'=>'Sep 2023','fees'=>'$60,000','rent'=>'$1,500','donation'=>'$0',    'other'=>'$800', 'total'=>'$62,300'],
    ['month'=>'Oct 2023','fees'=>'$61,000','rent'=>'$1,500','donation'=>'$3,000','other'=>'$1,000','total'=>'$66,500'],
    ['month'=>'Nov 2023','fees'=>'$59,000','rent'=>'$1,500','donation'=>'$0',    'other'=>'$500', 'total'=>'$61,000'],
    ['month'=>'Dec 2023','fees'=>'$55,000','rent'=>'$1,500','donation'=>'$5,000','other'=>'$2,000','total'=>'$63,500'],
    ['month'=>'Jan 2024','fees'=>'$63,700','rent'=>'$1,500','donation'=>'$3,000','other'=>'$1,500','total'=>'$69,700'],
];
@endphp
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table>
        <thead><tr><th>Month</th><th>Fees</th><th>Rent</th><th>Donation</th><th>Other</th><th>Total</th></tr></thead>
        <tbody>
        @foreach($monthly as $m)
        <tr>
            <td class="font-bold text-gray-900">{{$m['month']}}</td>
            <td class="text-gray-500">{{$m['fees']}}</td>
            <td class="text-gray-500">{{$m['rent']}}</td>
            <td class="text-gray-500">{{$m['donation']}}</td>
            <td class="text-gray-500">{{$m['other']}}</td>
            <td class="font-bold text-green-600">{{$m['total']}}</td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
