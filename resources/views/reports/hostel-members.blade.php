@extends('layouts.academic')
@section('title', 'Hostel Members')
@section('heading', 'Hostel Members Report')
@section('content')
@php
$hostels = [
    ['name'=>'Boys Hostel A', 'capacity'=>60,'students'=>52,'staff'=>3,'vacant'=>8, 'occupancy'=>'87%'],
    ['name'=>'Girls Hostel B','capacity'=>50,'students'=>48,'staff'=>2,'vacant'=>2, 'occupancy'=>'96%'],
    ['name'=>'Boys Hostel C', 'capacity'=>40,'students'=>35,'staff'=>2,'vacant'=>5, 'occupancy'=>'88%'],
];
@endphp
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table>
        <thead><tr><th>Hostel</th><th>Capacity</th><th>Students</th><th>Staff</th><th>Vacant</th><th>Occupancy</th></tr></thead>
        <tbody>
        @foreach($hostels as $h)
        <tr>
            <td class="font-bold text-gray-900">{{$h['name']}}</td>
            <td class="text-center font-bold">{{$h['capacity']}}</td>
            <td class="text-center font-bold text-blue-600">{{$h['students']}}</td>
            <td class="text-center font-bold text-amber-500">{{$h['staff']}}</td>
            <td class="text-center font-bold text-green-600">{{$h['vacant']}}</td>
            <td class="font-bold text-blue-600">{{$h['occupancy']}}</td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
