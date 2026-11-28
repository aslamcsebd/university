@extends('layouts.academic')
@section('title', 'My Class Schedule')
@section('heading', 'My Class Schedule')
@section('content')
@php
$days = ['Monday','Tuesday','Wednesday','Thursday','Friday'];
$slots = ['8–9 AM','9–10 AM','10–11 AM','11–12 PM','12–1 PM','1–2 PM','2–3 PM','3–4 PM'];
$timetable = [
    'Monday'    => ['9–10 AM'=>['sub'=>'Data Structures',    'code'=>'CS201','room'=>'Lab 3',  'color'=>'#6366f1'],
                    '2–3 PM' =>['sub'=>'Algorithms',          'code'=>'CS401','room'=>'Room 5', 'color'=>'#0ea5e9']],
    'Tuesday'   => ['11–12 PM'=>['sub'=>'Database Systems',  'code'=>'CS301','room'=>'Room 12','color'=>'#10b981']],
    'Wednesday' => ['9–10 AM'=>['sub'=>'Data Structures',    'code'=>'CS201','room'=>'Lab 3',  'color'=>'#6366f1'],
                    '2–3 PM' =>['sub'=>'Algorithms',          'code'=>'CS401','room'=>'Room 5', 'color'=>'#0ea5e9']],
    'Thursday'  => ['11–12 PM'=>['sub'=>'Database Systems',  'code'=>'CS301','room'=>'Room 12','color'=>'#10b981']],
    'Friday'    => ['2–4 PM'  =>['sub'=>'Software Engineering','code'=>'CS302','room'=>'Room 7','color'=>'#8b5cf6']],
];
@endphp
<div class="bg-white rounded-xl border border-gray-200 overflow-auto">
    <table style="min-width:700px;">
        <thead>
            <tr>
                <th style="width:90px;">Time</th>
                @foreach($days as $d)<th>{{$d}}</th>@endforeach
            </tr>
        </thead>
        <tbody>
        @foreach($slots as $slot)
        <tr>
            <td class="text-xs font-semibold text-gray-500 whitespace-nowrap">{{$slot}}</td>
            @foreach($days as $d)
            <td class="p-1.5">
                @if(isset($timetable[$d][$slot]))
                @php $c=$timetable[$d][$slot]; @endphp
                <div class="rounded-lg p-2 border-l-2" style="background:{{$c['color']}}18;border-left-color:{{$c['color']}}">
                    <div class="text-xs font-bold" style="color:{{$c['color']}}">{{$c['sub']}}</div>
                    <div class="text-xs text-gray-400 mt-0.5">{{$c['code']}} · {{$c['room']}}</div>
                </div>
                @else
                <div class="h-11"></div>
                @endif
            </td>
            @endforeach
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
