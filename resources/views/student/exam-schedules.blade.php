@extends('layouts.academic')
@section('title', 'Exam Schedules')
@section('heading', 'Exam Schedules')
@section('header-actions')
    <span class="text-xs text-gray-400 px-2 py-1.5">Semester 1 · 2025</span>
    <a href="#" class="inline-flex items-center gap-2 px-3 py-1.5 border border-blue-500 text-blue-600 rounded-lg text-xs font-semibold hover:bg-blue-50">⬇ Export</a>
@endsection
@section('content')
@php
$exams = [
    ['subject'=>'Data Structures',     'code'=>'CS201',  'type'=>'Mid-Term', 'date'=>'Jul 18, 2025','day'=>'Friday',   'time'=>'09:00 AM','duration'=>'2h','room'=>'Hall A',     'seat'=>'A-14','status'=>'Upcoming'],
    ['subject'=>'Calculus II',          'code'=>'MATH202','type'=>'Mid-Term', 'date'=>'Jul 20, 2025','day'=>'Sunday',   'time'=>'11:00 AM','duration'=>'2h','room'=>'Hall B',     'seat'=>'B-07','status'=>'Upcoming'],
    ['subject'=>'Physics Lab',          'code'=>'PHY101', 'type'=>'Practical','date'=>'Jul 22, 2025','day'=>'Tuesday',  'time'=>'02:00 PM','duration'=>'3h','room'=>'Physics Lab','seat'=>'P-03','status'=>'Upcoming'],
    ['subject'=>'Database Systems',     'code'=>'CS301',  'type'=>'Mid-Term', 'date'=>'Jul 25, 2025','day'=>'Friday',   'time'=>'09:00 AM','duration'=>'2h','room'=>'Hall A',     'seat'=>'A-22','status'=>'Upcoming'],
    ['subject'=>'Software Engineering', 'code'=>'CS302',  'type'=>'Mid-Term', 'date'=>'Jul 27, 2025','day'=>'Sunday',   'time'=>'02:00 PM','duration'=>'2h','room'=>'Hall C',     'seat'=>'C-11','status'=>'Upcoming'],
    ['subject'=>'Data Structures',     'code'=>'CS201',  'type'=>'Final',    'date'=>'Sep 10, 2025','day'=>'Wednesday','time'=>'09:00 AM','duration'=>'3h','room'=>'Hall A',     'seat'=>'A-14','status'=>'Scheduled'],
    ['subject'=>'Calculus II',          'code'=>'MATH202','type'=>'Final',    'date'=>'Sep 12, 2025','day'=>'Friday',   'time'=>'11:00 AM','duration'=>'3h','room'=>'Hall B',     'seat'=>'B-07','status'=>'Scheduled'],
    ['subject'=>'Database Systems',     'code'=>'CS301',  'type'=>'Final',    'date'=>'Sep 15, 2025','day'=>'Monday',   'time'=>'09:00 AM','duration'=>'3h','room'=>'Hall A',     'seat'=>'A-22','status'=>'Scheduled'],
];
@endphp
<div class="grid grid-cols-4 gap-4 mb-6">
    @foreach([['Total Exams',count($exams),'📝'],['Upcoming',5,'⏰'],['Finals',3,'🎯'],['Practicals',1,'🔬']] as $s)
    <x-stat-card :value="$s[1]" :label="$s[0]" :symbol="$s[2]" accent="text-gray-900" />
    @endforeach
</div>

<div class="bg-white rounded-xl border border-gray-200 overflow-hidden mb-5">
    <div class="px-5 py-3 border-b border-gray-200 flex items-center justify-between">
        <span class="font-semibold text-gray-900 text-sm">⏰ Upcoming Exams</span>
        <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">5 exams</span>
    </div>
    <div class="p-4 grid grid-cols-3 gap-4">
        @foreach(array_filter($exams, fn($e) => $e['status']==='Upcoming') as $exam)
        @php $typeColors=['Mid-Term'=>'bg-amber-100 text-amber-700','Final'=>'bg-red-100 text-red-700','Practical'=>'bg-pink-100 text-pink-700']; @endphp
        <div class="border border-gray-200 rounded-xl p-4 border-t-4" style="border-top-color:#6366f1">
            <div class="flex items-center justify-between mb-3">
                <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-indigo-100 text-indigo-700">{{$exam['code']}}</span>
                <span class="px-2 py-0.5 rounded-full text-xs font-bold {{ $typeColors[$exam['type']] ?? 'bg-gray-100 text-gray-600' }}">{{$exam['type']}}</span>
            </div>
            <div class="font-bold text-gray-900 mb-3">{{$exam['subject']}}</div>
            <div class="bg-gray-50 rounded-lg p-3 space-y-2">
                @foreach([['📅','Date',$exam['date']],['⏰','Time',$exam['time']],['📍','Room',$exam['room']],['💺','Seat',$exam['seat']],['⏱','Duration',$exam['duration']]] as $r)
                <div class="flex justify-between text-xs">
                    <span class="text-gray-400">{{$r[0]}} {{$r[1]}}</span>
                    <span class="font-bold text-gray-900">{{$r[2]}}</span>
                </div>
                @endforeach
            </div>
        </div>
        @endforeach
    </div>
</div>

<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <div class="px-5 py-3 border-b border-gray-200"><span class="font-semibold text-gray-900 text-sm">📋 Full Exam Schedule</span></div>
    <div class="overflow-x-auto">
        <table>
            <thead><tr><th>#</th><th>Subject</th><th>Type</th><th>Date</th><th>Day</th><th>Time</th><th>Duration</th><th>Room</th><th>Seat</th><th>Status</th></tr></thead>
            <tbody>
            @foreach($exams as $i => $exam)
            @php $statusColors=['Upcoming'=>'bg-blue-100 text-blue-700','Scheduled'=>'bg-gray-100 text-gray-600','Completed'=>'bg-green-100 text-green-700']; @endphp
            <tr>
                <td class="text-gray-400 text-xs">{{$i+1}}</td>
                <td>
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-lg bg-indigo-50 flex items-center justify-center text-xs font-bold text-indigo-600">{{substr($exam['code'],0,2)}}</div>
                        <span class="font-semibold text-gray-900 text-xs">{{$exam['subject']}}</span>
                    </div>
                </td>
                <td><span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $typeColors[$exam['type']] ?? 'bg-gray-100 text-gray-600' }}">{{$exam['type']}}</span></td>
                <td class="font-semibold text-gray-900 whitespace-nowrap">{{$exam['date']}}</td>
                <td class="text-gray-500">{{$exam['day']}}</td>
                <td class="text-gray-500 whitespace-nowrap">{{$exam['time']}}</td>
                <td class="text-gray-500">{{$exam['duration']}}</td>
                <td class="text-gray-500">{{$exam['room']}}</td>
                <td><span class="px-2 py-0.5 rounded-full text-xs font-bold bg-indigo-100 text-indigo-700">{{$exam['seat']}}</span></td>
                <td><span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $statusColors[$exam['status']] ?? 'bg-gray-100 text-gray-600' }}">{{$exam['status']}}</span></td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
