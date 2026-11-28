@extends('layouts.academic')
@section('title', 'Class Rooms')
@section('heading', 'Class Rooms')
@section('header-actions')
    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">+ Add Room</a>
@endsection
@section('content')
@php
$rooms = [
    ['id'=>'CR-001','name'=>'Room 101','building'=>'Block A','type'=>'Lecture','capacity'=>50,'status'=>'Available','features'=>['Projector','AC','WiFi']],
    ['id'=>'CR-002','name'=>'Room 102','building'=>'Block A','type'=>'Lecture','capacity'=>50,'status'=>'Occupied', 'features'=>['Projector','AC']],
    ['id'=>'CR-003','name'=>'Lab 1',   'building'=>'Block B','type'=>'Lab',    'capacity'=>30,'status'=>'Available','features'=>['Computers','AC','WiFi']],
    ['id'=>'CR-004','name'=>'Hall A',  'building'=>'Block C','type'=>'Hall',   'capacity'=>200,'status'=>'Available','features'=>['Projector','AC','Mic']],
    ['id'=>'CR-005','name'=>'Lab 2',   'building'=>'Block B','type'=>'Lab',    'capacity'=>30,'status'=>'Maintenance','features'=>['Computers']],
];
@endphp
<div class="grid grid-cols-4 gap-4 mb-6">
    @foreach([['Total Rooms','5','🏫'],['Available','3','✅'],['Occupied','1','🔴'],['Maintenance','1','🔧']] as $s)
    <x-stat-card :value="$s[1]" :label="$s[0]" :symbol="$s[2]" accent="text-gray-900" />
    @endforeach
</div>
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table>
        <thead><tr><th>ID</th><th>Room</th><th>Building</th><th>Type</th><th>Capacity</th><th>Features</th><th>Status</th><th class="row-action-heading">Actions</th></tr></thead>
        <tbody>
        @foreach($rooms as $r)
        @php $colors=['Available'=>'bg-green-100 text-green-700','Occupied'=>'bg-red-100 text-red-700','Maintenance'=>'bg-amber-100 text-amber-700']; @endphp
        <tr>
            <td class="font-bold text-blue-600">{{$r['id']}}</td>
            <td class="font-semibold text-gray-900">{{$r['name']}}</td>
            <td class="text-gray-500">{{$r['building']}}</td>
            <td class="text-gray-500">{{$r['type']}}</td>
            <td class="text-center font-bold text-gray-900">{{$r['capacity']}}</td>
            <td><div class="flex gap-1 flex-wrap">@foreach($r['features'] as $f)<span class="px-1.5 py-0.5 bg-gray-100 rounded text-xs text-gray-600">{{$f}}</span>@endforeach</div></td>
            <td><span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $colors[$r['status']] ?? 'bg-gray-100 text-gray-600' }}">{{$r['status']}}</span></td>
            <td class="row-action-cell"><div class="row-actions"><x-row-action icon="edit" label="Edit" href="#" /><x-row-action icon="delete" label="Delete" href="#" /></div></td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
