@extends('layouts.academic')
@section('title', 'Sections')
@section('heading', 'Sections')
@section('header-actions')
    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">+ Add Section</a>
@endsection
@section('content')
@php
$sections = [
    ['id'=>'SEC-001','name'=>'Section A','program'=>'B.Sc CS',    'semester'=>'Sem 1','capacity'=>40,'enrolled'=>38,'room'=>'Room 101'],
    ['id'=>'SEC-002','name'=>'Section B','program'=>'B.Sc CS',    'semester'=>'Sem 1','capacity'=>40,'enrolled'=>35,'room'=>'Room 102'],
    ['id'=>'SEC-003','name'=>'Section A','program'=>'B.A English','semester'=>'Sem 2','capacity'=>35,'enrolled'=>30,'room'=>'Room 201'],
    ['id'=>'SEC-004','name'=>'Section A','program'=>'B.E Civil',  'semester'=>'Sem 3','capacity'=>45,'enrolled'=>44,'room'=>'Lab 3'],
    ['id'=>'SEC-005','name'=>'Section B','program'=>'B.E Civil',  'semester'=>'Sem 3','capacity'=>45,'enrolled'=>40,'room'=>'Lab 4'],
];
@endphp
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table>
        <thead><tr><th>ID</th><th>Section</th><th>Program</th><th>Semester</th><th>Room</th><th>Capacity</th><th>Enrolled</th><th>Fill %</th><th>Action</th></tr></thead>
        <tbody>
        @foreach($sections as $s)
        @php $pct=round($s['enrolled']/$s['capacity']*100); $bar=$pct>=90?'bg-red-500':($pct>=70?'bg-amber-400':'bg-green-500'); $txt=$pct>=90?'text-red-500':($pct>=70?'text-amber-500':'text-green-600'); @endphp
        <tr>
            <td class="font-bold text-blue-600">{{$s['id']}}</td>
            <td class="font-bold text-gray-900">{{$s['name']}}</td>
            <td class="text-gray-500">{{$s['program']}}</td>
            <td class="text-gray-500">{{$s['semester']}}</td>
            <td class="text-gray-500">{{$s['room']}}</td>
            <td class="text-center text-gray-700">{{$s['capacity']}}</td>
            <td class="text-center font-bold text-gray-900">{{$s['enrolled']}}</td>
            <td>
                <div class="flex items-center gap-2">
                    <div class="flex-1 h-1.5 bg-gray-100 rounded-full overflow-hidden"><div class="h-full {{ $bar }} rounded-full" style="width:{{$pct}}%"></div></div>
                    <span class="text-xs font-bold {{ $txt }}">{{$pct}}%</span>
                </div>
            </td>
            <td><div class="flex gap-3"><a href="#" class="text-xs text-blue-600 font-semibold">Edit</a><a href="#" class="text-xs text-red-500 font-semibold">Delete</a></div></td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
