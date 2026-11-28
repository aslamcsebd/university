@extends('layouts.academic')
@section('title', 'My Exam Schedules')
@section('heading', 'My Exam Schedules')
@section('content')
@php
$exams = [
    ['subject'=>'Data Structures',      'code'=>'CS201','type'=>'Mid-Term','date'=>'Jul 20, 2025','time'=>'9:00 AM', 'room'=>'Hall A','students'=>32,'status'=>'Upcoming'],
    ['subject'=>'Database Systems',     'code'=>'CS301','type'=>'Mid-Term','date'=>'Jul 22, 2025','time'=>'11:00 AM','room'=>'Hall B','students'=>28,'status'=>'Upcoming'],
    ['subject'=>'Software Engineering', 'code'=>'CS302','type'=>'Quiz',    'date'=>'Jul 18, 2025','time'=>'2:00 PM', 'room'=>'Room 7','students'=>30,'status'=>'Upcoming'],
    ['subject'=>'Algorithms',           'code'=>'CS401','type'=>'Final',   'date'=>'Aug 10, 2025','time'=>'9:00 AM', 'room'=>'Hall C','students'=>30,'status'=>'Scheduled'],
    ['subject'=>'Data Structures',      'code'=>'CS201','type'=>'Quiz',    'date'=>'Jun 15, 2025','time'=>'9:00 AM', 'room'=>'Lab 3', 'students'=>32,'status'=>'Completed'],
];
@endphp
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table>
        <thead><tr><th>Subject</th><th>Type</th><th>Date</th><th>Time</th><th>Room</th><th>Students</th><th>Status</th></tr></thead>
        <tbody>
        @foreach($exams as $e)
        @php $colors=['Completed'=>'bg-green-100 text-green-700','Upcoming'=>'bg-blue-100 text-blue-700','Scheduled'=>'bg-amber-100 text-amber-700']; @endphp
        <tr>
            <td>
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-indigo-50 flex items-center justify-center text-xs font-bold text-indigo-600">{{substr($e['code'],0,2)}}</div>
                    <div>
                        <div class="font-semibold text-gray-900 text-sm">{{$e['subject']}}</div>
                        <div class="text-xs text-gray-400">{{$e['code']}}</div>
                    </div>
                </div>
            </td>
            <td><span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-indigo-100 text-indigo-700">{{$e['type']}}</span></td>
            <td class="font-semibold text-gray-900">{{$e['date']}}</td>
            <td class="text-gray-500">{{$e['time']}}</td>
            <td class="text-gray-500">{{$e['room']}}</td>
            <td class="font-bold text-blue-600">{{$e['students']}}</td>
            <td><span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $colors[$e['status']] ?? 'bg-gray-100 text-gray-600' }}">{{$e['status']}}</span></td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
