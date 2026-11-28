@extends('layouts.academic')
@section('title', 'Class Schedules')
@section('heading', 'Class Schedules')
@section('header-actions')
    <span class="text-xs text-gray-400 px-2 py-1.5">Semester 1 · 2025</span>
    <a href="#" class="inline-flex items-center gap-2 px-3 py-1.5 border border-blue-500 text-blue-600 rounded-lg text-xs font-semibold hover:bg-blue-50">⬇ Export</a>
@endsection
@section('content')
@php
$schedule = [
    'Monday'    => [
        ['start'=>'09:00','end'=>'11:00','subject'=>'Data Structures',     'code'=>'CS201',  'room'=>'Lab 1',      'staff'=>'Dr. Mitchell',  'type'=>'Lab'],
        ['start'=>'14:00','end'=>'16:00','subject'=>'Software Engineering','code'=>'CS302',  'room'=>'Hall A',     'staff'=>'Mr. Hargreaves','type'=>'Lecture'],
    ],
    'Tuesday'   => [
        ['start'=>'10:00','end'=>'12:00','subject'=>'Calculus II',         'code'=>'MATH202','room'=>'Hall B',     'staff'=>'Prof. Okafor',  'type'=>'Lecture'],
        ['start'=>'15:00','end'=>'17:00','subject'=>'Database Systems',    'code'=>'CS301',  'room'=>'Lab 2',      'staff'=>'Dr. Yusuf',     'type'=>'Lab'],
    ],
    'Wednesday' => [
        ['start'=>'09:00','end'=>'10:00','subject'=>'Data Structures',     'code'=>'CS201',  'room'=>'Hall A',     'staff'=>'Dr. Mitchell',  'type'=>'Lecture'],
        ['start'=>'14:00','end'=>'16:00','subject'=>'Physics Lab',         'code'=>'PHY101', 'room'=>'Physics Lab','staff'=>'Dr. Nair',      'type'=>'Practical'],
    ],
    'Thursday'  => [
        ['start'=>'11:00','end'=>'13:00','subject'=>'Database Systems',    'code'=>'CS301',  'room'=>'Hall B',     'staff'=>'Dr. Yusuf',     'type'=>'Lecture'],
        ['start'=>'14:00','end'=>'15:00','subject'=>'Calculus II',         'code'=>'MATH202','room'=>'Seminar 1',  'staff'=>'Prof. Okafor',  'type'=>'Tutorial'],
    ],
    'Friday'    => [
        ['start'=>'09:00','end'=>'11:00','subject'=>'Software Engineering','code'=>'CS302',  'room'=>'Lab 1',      'staff'=>'Mr. Hargreaves','type'=>'Lab'],
        ['start'=>'13:00','end'=>'14:00','subject'=>'Physics Lab',         'code'=>'PHY101', 'room'=>'Hall A',     'staff'=>'Dr. Nair',      'type'=>'Lecture'],
    ],
];
$typeClasses=['Lecture'=>'bg-blue-100 text-blue-700','Lab'=>'bg-green-100 text-green-700','Practical'=>'bg-pink-100 text-pink-700','Tutorial'=>'bg-amber-100 text-amber-700'];
@endphp
<div class="grid grid-cols-4 gap-4 mb-6">
    @foreach([['Total Classes',10,'📚'],['Days / Week',5,'📅'],['Labs',3,'🔬'],['Lectures',5,'🎓']] as $s)
    <x-stat-card :value="$s[1]" :label="$s[0]" :symbol="$s[2]" accent="text-gray-900" />
    @endforeach
</div>

@foreach($schedule as $day => $classes)
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden mb-4">
    <div class="px-5 py-3 bg-gray-50 border-b border-gray-200">
        <span class="font-bold text-gray-900 text-sm">{{$day}}</span>
    </div>
    <div class="divide-y divide-gray-100">
        @foreach($classes as $cls)
        <div class="px-5 py-3 flex items-center gap-4">
            <div class="text-xs font-bold text-gray-500 w-28 flex-shrink-0">{{$cls['start']}} – {{$cls['end']}}</div>
            <div class="w-8 h-8 rounded-lg bg-indigo-50 flex items-center justify-center text-xs font-bold text-indigo-600 flex-shrink-0">{{substr($cls['code'],0,2)}}</div>
            <div class="flex-1">
                <div class="font-semibold text-gray-900 text-sm">{{$cls['subject']}}</div>
                <div class="text-xs text-gray-400 mt-0.5">{{$cls['staff']}} · {{$cls['room']}}</div>
            </div>
            <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $typeClasses[$cls['type']] ?? 'bg-gray-100 text-gray-600' }}">{{$cls['type']}}</span>
        </div>
        @endforeach
    </div>
</div>
@endforeach
@endsection
