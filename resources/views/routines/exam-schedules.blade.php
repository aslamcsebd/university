@extends('layouts.academic')
@section('title', 'Exam Schedules')
@section('heading', 'Exam Schedules')
@section('header-actions')
    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">⬇ Download Schedule</a>
@endsection
@section('content')
@php
$schedule = [
    ['date'=>'Jul 18, 2025','day'=>'Friday',   'subject'=>'Data Structures',     'code'=>'CS201',  'time'=>'09:00 AM','duration'=>'3 hrs','room'=>'Hall A','invigilator'=>'Dr. Nair'],
    ['date'=>'Jul 20, 2025','day'=>'Sunday',   'subject'=>'Calculus II',          'code'=>'MATH202','time'=>'11:00 AM','duration'=>'3 hrs','room'=>'Hall B','invigilator'=>'Prof. Chen'],
    ['date'=>'Jul 22, 2025','day'=>'Tuesday',  'subject'=>'Physics Lab',          'code'=>'PHY101', 'time'=>'02:00 PM','duration'=>'2 hrs','room'=>'Physics Lab','invigilator'=>'Dr. Nair'],
    ['date'=>'Jul 24, 2025','day'=>'Thursday', 'subject'=>'Database Systems',     'code'=>'CS301',  'time'=>'09:00 AM','duration'=>'3 hrs','room'=>'Hall A','invigilator'=>'Dr. Mitchell'],
    ['date'=>'Jul 25, 2025','day'=>'Friday',   'subject'=>'Software Engineering', 'code'=>'CS302',  'time'=>'11:00 AM','duration'=>'3 hrs','room'=>'Hall C','invigilator'=>'Prof. Okafor'],
];
@endphp
<div class="bg-blue-900 rounded-xl px-6 py-4 mb-5 flex items-center justify-between">
    <div>
        <div class="text-base font-bold text-white">Mid-Term Examination — Semester 3</div>
        <div class="text-xs text-blue-200 mt-1">B.Sc Computer Science · July 18–25, 2025</div>
    </div>
    <span class="px-4 py-1.5 bg-white/20 rounded-full text-xs font-bold text-white">Upcoming</span>
</div>
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table>
        <thead><tr><th>Date</th><th>Day</th><th>Subject</th><th>Code</th><th>Time</th><th>Duration</th><th>Room</th><th>Invigilator</th></tr></thead>
        <tbody>
        @foreach($schedule as $s)
        <tr>
            <td class="font-bold text-gray-900">{{$s['date']}}</td>
            <td class="text-gray-500">{{$s['day']}}</td>
            <td class="font-semibold text-gray-900">{{$s['subject']}}</td>
            <td><span class="px-2 py-0.5 bg-blue-50 text-blue-600 rounded text-xs font-bold">{{$s['code']}}</span></td>
            <td class="font-semibold text-blue-600">{{$s['time']}}</td>
            <td class="text-gray-500">{{$s['duration']}}</td>
            <td class="text-gray-500">{{$s['room']}}</td>
            <td class="text-gray-500 text-xs">{{$s['invigilator']}}</td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
