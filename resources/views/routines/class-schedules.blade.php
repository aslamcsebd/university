@extends('layouts.academic')
@section('title', 'Class Schedules')
@section('heading', 'Class Schedules')
@section('content')
@php
$days = ['Monday','Tuesday','Wednesday','Thursday','Friday'];
$slots = ['08:00-09:00','09:00-10:00','10:00-11:00','11:00-12:00','12:00-13:00','14:00-15:00','15:00-16:00'];
$schedule = [
    'Monday'    => ['09:00-10:00'=>['CS201','Data Structures','Dr. Mitchell','Room 101','#6366f1'],'14:00-15:00'=>['CS301','Database Systems','Dr. Yusuf','Room 102','#f59e0b']],
    'Tuesday'   => ['10:00-11:00'=>['MATH202','Calculus II','Prof. Okafor','Hall B','#0ea5e9'],'15:00-16:00'=>['CS302','Software Eng','Mr. Hargreaves','Room 103','#8b5cf6']],
    'Wednesday' => ['09:00-10:00'=>['PHY101','Physics Lab','Dr. Nair','Lab 1','#10b981'],'11:00-12:00'=>['CS201','Data Structures','Dr. Mitchell','Room 101','#6366f1']],
    'Thursday'  => ['10:00-11:00'=>['CS302','Software Eng','Mr. Hargreaves','Room 103','#8b5cf6'],'14:00-15:00'=>['MATH202','Calculus II','Prof. Okafor','Hall B','#0ea5e9']],
    'Friday'    => ['09:00-10:00'=>['CS301','Database Systems','Dr. Yusuf','Room 102','#f59e0b']],
];
@endphp
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <div class="px-5 py-3 border-b border-gray-200 flex gap-3">
        <select class="form-select" style="width:200px;"><option>B.Sc CS — Sem 3</option></select>
        <select class="form-select" style="width:160px;"><option>Section A</option></select>
    </div>
    <div class="overflow-x-auto p-4">
        <table style="border-collapse:separate;border-spacing:4px;min-width:700px;">
            <thead>
                <tr>
                    <th class="bg-gray-50 text-gray-500 text-xs px-3 py-2 rounded-lg font-semibold w-24 text-center">Time</th>
                    @foreach($days as $d)
                    <th class="bg-gray-800 text-gray-100 text-xs px-3 py-2 rounded-lg font-semibold">{{$d}}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
            @foreach($slots as $slot)
            <tr>
                <td class="text-xs font-semibold text-gray-500 px-2 py-1.5 bg-gray-50 rounded-lg text-center">{{$slot}}</td>
                @foreach($days as $d)
                <td class="p-0.5">
                    @if(isset($schedule[$d][$slot]))
                    @php $cls=$schedule[$d][$slot]; @endphp
                    <div class="rounded-lg p-2 min-h-[56px] border-l-2" style="background:{{$cls[4]}}18;border-left-color:{{$cls[4]}}">
                        <div class="text-xs font-bold" style="color:{{$cls[4]}}">{{$cls[0]}}</div>
                        <div class="text-xs font-semibold text-gray-800 mt-0.5">{{$cls[1]}}</div>
                        <div class="text-xs text-gray-400 mt-0.5">{{$cls[2]}} · {{$cls[3]}}</div>
                    </div>
                    @else
                    <div class="min-h-[56px] bg-gray-50 rounded-lg border border-dashed border-gray-200"></div>
                    @endif
                </td>
                @endforeach
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
