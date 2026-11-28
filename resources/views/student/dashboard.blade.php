@extends('layouts.academic')
@section('title', 'Student Dashboard')
@section('heading', 'Student Dashboard')
@section('header-actions')
    <span class="text-xs text-gray-400 px-2 py-1.5">Semester 1 · 2025</span>
    <span class="px-3 py-1.5 bg-green-100 text-green-700 rounded-lg text-xs font-semibold">🟢 Active</span>
@endsection
@section('content')
@php
$student=['name'=>'Alex Johnson','id'=>'STU-2025-0042','course'=>'Bachelor of Computer Science','dept'=>'Computer Science','semester'=>'Semester 3','batch'=>'2023–2026','gpa'=>'3.72','avatar'=>'AJ'];
$todayClasses=[
    ['time'=>'09:00–11:00','subject'=>'Data Structures','code'=>'CS201','room'=>'Lab 1','staff'=>'Dr. Mitchell'],
    ['time'=>'11:00–12:00','subject'=>'Calculus II',    'code'=>'MATH202','room'=>'Hall B','staff'=>'Prof. Okafor'],
    ['time'=>'14:00–16:00','subject'=>'Physics Lab',    'code'=>'PHY101','room'=>'Physics Lab','staff'=>'Dr. Nair'],
];
$subjects=[
    ['name'=>'Data Structures',      'code'=>'CS201',  'staff'=>'Dr. Mitchell',   'attendance'=>88,'grade'=>'A-'],
    ['name'=>'Calculus II',          'code'=>'MATH202','staff'=>'Prof. Okafor',   'attendance'=>92,'grade'=>'B+'],
    ['name'=>'Physics Lab',          'code'=>'PHY101', 'staff'=>'Dr. Nair',       'attendance'=>75,'grade'=>'B'],
    ['name'=>'Database Systems',     'code'=>'CS301',  'staff'=>'Dr. Yusuf',      'attendance'=>95,'grade'=>'A'],
    ['name'=>'Software Engineering', 'code'=>'CS302',  'staff'=>'Mr. Hargreaves', 'attendance'=>80,'grade'=>'B+'],
];
$upcomingExams=[
    ['subject'=>'Data Structures','code'=>'CS201',  'date'=>'Jul 18, 2025','time'=>'09:00 AM','room'=>'Hall A',      'type'=>'Mid-Term'],
    ['subject'=>'Calculus II',    'code'=>'MATH202','date'=>'Jul 20, 2025','time'=>'11:00 AM','room'=>'Hall B',      'type'=>'Mid-Term'],
    ['subject'=>'Physics Lab',    'code'=>'PHY101', 'date'=>'Jul 22, 2025','time'=>'02:00 PM','room'=>'Physics Lab', 'type'=>'Practical'],
];
$assignments=[
    ['title'=>'Binary Tree Implementation','subject'=>'CS201',  'due'=>'Jul 15, 2025','status'=>'Pending'],
    ['title'=>'Integration Problems Set 3', 'subject'=>'MATH202','due'=>'Jul 16, 2025','status'=>'Submitted'],
    ['title'=>'Lab Report – Optics',        'subject'=>'PHY101', 'due'=>'Jul 18, 2025','status'=>'Pending'],
];
$fees=['total'=>1200,'paid'=>900,'due'=>300,'dueDate'=>'Jul 31, 2025'];
$overallAtt=86;
@endphp

{{-- Profile Banner --}}
<div class="bg-blue-900 rounded-xl p-6 mb-6 flex items-center gap-5">
    <div class="w-16 h-16 rounded-full bg-indigo-100 flex items-center justify-center text-2xl font-bold text-indigo-600 flex-shrink-0 border-4 border-white/20">{{$student['avatar']}}</div>
    <div class="flex-1">
        <div class="text-xl font-bold text-white">{{$student['name']}}</div>
        <div class="text-xs text-blue-200 mt-1">{{$student['id']}} · {{$student['course']}}</div>
        <div class="flex gap-2 mt-2 flex-wrap">
            @foreach([['🏛',$student['dept']],['📅',$student['semester']],['🎓',$student['batch']]] as $tag)
            <span class="text-xs font-semibold px-2.5 py-1 bg-white/10 text-blue-100 rounded-full">{{$tag[0]}} {{$tag[1]}}</span>
            @endforeach
        </div>
    </div>
    <x-stat-card :value="$student['gpa']" label="CGPA" :compact="true" />
</div>

{{-- Stats --}}
<div class="grid grid-cols-5 gap-4 mb-6">
    @foreach([['Subjects',count($subjects),'📚'],['Attendance',$overallAtt.'%','✅'],['Exams',count($upcomingExams),'📝'],['Assignments',count($assignments),'📋'],['Fees Due','$'.$fees['due'],'💰']] as $s)
    <x-stat-card :value="$s[1]" :label="$s[0]" :symbol="$s[2]" accent="text-gray-900" />
    @endforeach
</div>

<div class="grid grid-cols-3 gap-5">
    {{-- Today's Classes --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-5 py-3 border-b border-gray-200"><span class="font-semibold text-gray-900 text-sm">📅 Today's Classes</span></div>
        <div class="divide-y divide-gray-100">
            @foreach($todayClasses as $c)
            <div class="px-4 py-3">
                <div class="flex items-center gap-2 mb-0.5">
                    <span class="text-xs font-bold text-gray-500">{{$c['time']}}</span>
                </div>
                <div class="font-semibold text-gray-900 text-sm">{{$c['subject']}}</div>
                <div class="text-xs text-gray-400 mt-0.5">{{$c['staff']}} · {{$c['room']}}</div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Upcoming Exams --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-5 py-3 border-b border-gray-200"><span class="font-semibold text-gray-900 text-sm">📝 Upcoming Exams</span></div>
        <div class="divide-y divide-gray-100">
            @foreach($upcomingExams as $e)
            <div class="px-4 py-3">
                <div class="flex items-center justify-between mb-0.5">
                    <span class="font-semibold text-gray-900 text-sm">{{$e['subject']}}</span>
                    <span class="px-1.5 py-0.5 bg-amber-100 text-amber-700 rounded text-xs font-semibold">{{$e['type']}}</span>
                </div>
                <div class="text-xs text-gray-500">{{$e['date']}} · {{$e['time']}} · {{$e['room']}}</div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Assignments --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-5 py-3 border-b border-gray-200"><span class="font-semibold text-gray-900 text-sm">📋 Assignments</span></div>
        <div class="divide-y divide-gray-100">
            @foreach($assignments as $a)
            <div class="px-4 py-3">
                <div class="flex items-center justify-between mb-0.5">
                    <span class="font-semibold text-gray-900 text-sm">{{$a['title']}}</span>
                    <span class="px-1.5 py-0.5 rounded text-xs font-semibold {{ $a['status']==='Submitted' ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700' }}">{{$a['status']}}</span>
                </div>
                <div class="text-xs text-gray-500">{{$a['subject']}} · Due {{$a['due']}}</div>
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- Subject Attendance --}}
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden mt-5">
    <div class="px-5 py-3 border-b border-gray-200"><span class="font-semibold text-gray-900 text-sm">📊 Subject Attendance</span></div>
    <table>
        <thead><tr><th>Subject</th><th>Staff</th><th class="text-center">Attendance</th><th class="text-center">Grade</th></tr></thead>
        <tbody>
        @foreach($subjects as $s)
        @php $bar=$s['attendance']>=85?'bg-green-500':($s['attendance']>=75?'bg-amber-400':'bg-red-500'); @endphp
        <tr>
            <td>
                <div class="font-semibold text-gray-900 text-sm">{{$s['name']}}</div>
                <div class="text-xs text-gray-400">{{$s['code']}}</div>
            </td>
            <td class="text-gray-500 text-xs">{{$s['staff']}}</td>
            <td>
                <div class="flex items-center gap-2">
                    <div class="flex-1 h-1.5 bg-gray-100 rounded-full overflow-hidden"><div class="{{$bar}} h-full rounded-full" style="width:{{$s['attendance']}}%"></div></div>
                    <span class="text-xs font-bold text-gray-700 w-8">{{$s['attendance']}}%</span>
                </div>
            </td>
            <td class="text-center"><span class="px-2 py-0.5 rounded-full text-xs font-bold bg-indigo-100 text-indigo-700">{{$s['grade']}}</span></td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
