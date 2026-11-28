@extends('layouts.academic')
@section('title', 'My Classes')
@section('heading', 'My Classes')
@section('content')
@php
$classes = [
    ['subject'=>'Data Structures',      'code'=>'CS201','batch'=>'2023','section'=>'A','students'=>32,'schedule'=>'Mon/Wed 9–10 AM', 'room'=>'Lab 3',  'att'=>88],
    ['subject'=>'Database Systems',     'code'=>'CS301','batch'=>'2022','section'=>'B','students'=>28,'schedule'=>'Tue/Thu 11–12 PM','room'=>'Room 12','att'=>92],
    ['subject'=>'Software Engineering', 'code'=>'CS302','batch'=>'2022','section'=>'A','students'=>30,'schedule'=>'Fri 2–4 PM',      'room'=>'Room 7', 'att'=>85],
    ['subject'=>'Algorithms',           'code'=>'CS401','batch'=>'2021','section'=>'C','students'=>30,'schedule'=>'Mon/Wed 2–3 PM',  'room'=>'Room 5', 'att'=>90],
];
@endphp
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table>
        <thead><tr><th>Subject</th><th>Batch</th><th>Section</th><th>Students</th><th>Schedule</th><th>Room</th><th>Avg Attendance</th><th class="row-action-heading">Actions</th></tr></thead>
        <tbody>
        @foreach($classes as $c)
        @php $attColor=$c['att']>=85?'text-green-600':($c['att']>=75?'text-amber-500':'text-red-500'); @endphp
        <tr>
            <td>
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-indigo-50 flex items-center justify-center text-xs font-bold text-indigo-600">{{substr($c['code'],0,2)}}</div>
                    <div>
                        <div class="font-bold text-gray-900 text-sm">{{$c['subject']}}</div>
                        <div class="text-xs text-gray-400">{{$c['code']}}</div>
                    </div>
                </div>
            </td>
            <td class="text-gray-500">{{$c['batch']}}</td>
            <td><span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-indigo-100 text-indigo-700">{{$c['section']}}</span></td>
            <td class="font-bold text-blue-600">{{$c['students']}}</td>
            <td class="text-gray-500 text-xs">{{$c['schedule']}}</td>
            <td class="text-gray-500 text-xs">{{$c['room']}}</td>
            <td class="font-bold {{ $attColor }}">{{$c['att']}}%</td>
            <td class="row-action-cell">
                <div class="row-actions">
                    <x-row-action icon="view" label="Attendance" show-label href="/teacher/attendance" />
                    <x-row-action icon="view" label="Marks" show-label href="/teacher/mark-entry" />
                </div>
            </td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
