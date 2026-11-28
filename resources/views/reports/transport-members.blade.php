@extends('layouts.academic')
@section('title', 'Transport Members')
@section('heading', 'Transport Members Report')
@section('content')
@php
$routes = [
    ['route'=>'Route A','vehicle'=>'ABC-1234','capacity'=>40,'students'=>32,'staff'=>2,'total'=>34,'occupancy'=>'85%'],
    ['route'=>'Route B','vehicle'=>'DEF-5678','capacity'=>40,'students'=>28,'staff'=>1,'total'=>29,'occupancy'=>'73%'],
    ['route'=>'Route C','vehicle'=>'GHI-9012','capacity'=>15,'students'=>12,'staff'=>1,'total'=>13,'occupancy'=>'87%'],
    ['route'=>'Route E','vehicle'=>'MNO-7890','capacity'=>25,'students'=>20,'staff'=>2,'total'=>22,'occupancy'=>'88%'],
];
@endphp
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table>
        <thead><tr><th>Route</th><th>Vehicle</th><th>Capacity</th><th>Students</th><th>Staff</th><th>Total</th><th>Occupancy</th></tr></thead>
        <tbody>
        @foreach($routes as $r)
        <tr>
            <td class="font-bold text-gray-900">{{$r['route']}}</td>
            <td class="text-gray-500 text-xs">{{$r['vehicle']}}</td>
            <td class="text-center font-bold">{{$r['capacity']}}</td>
            <td class="text-center font-bold text-blue-600">{{$r['students']}}</td>
            <td class="text-center font-bold text-amber-500">{{$r['staff']}}</td>
            <td class="text-center font-bold">{{$r['total']}}</td>
            <td class="font-bold text-green-600">{{$r['occupancy']}}</td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
