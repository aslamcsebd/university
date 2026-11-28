@extends('layouts.academic')
@section('title', 'Transcript')
@section('heading', 'Transcript')
@section('header-actions')
    <span class="text-xs text-gray-400 px-2 py-1.5">Academic Record</span>
    <a href="#" class="inline-flex items-center gap-2 px-3 py-1.5 border border-blue-500 text-blue-600 rounded-lg text-xs font-semibold hover:bg-blue-50">⬇ Download PDF</a>
@endsection
@section('content')
@php
$student=['name'=>'Alex Johnson','id'=>'STU-2025-0042','course'=>'Bachelor of Computer Science','dept'=>'Computer Science','batch'=>'2023–2026','session'=>'2023–2024','avatar'=>'AJ'];
$semesters=[
    ['name'=>'Semester 1','session'=>'2023–2024','status'=>'Completed','gpa'=>3.80,'subjects'=>[
        ['code'=>'CS101', 'name'=>'Introduction to Programming','credits'=>3,'marks'=>88,'grade'=>'A-','points'=>3.7],
        ['code'=>'MATH101','name'=>'Calculus I',                'credits'=>3,'marks'=>82,'grade'=>'B+','points'=>3.3],
        ['code'=>'PHY101', 'name'=>'Physics I',                 'credits'=>3,'marks'=>91,'grade'=>'A', 'points'=>4.0],
        ['code'=>'ENG101', 'name'=>'English Communication',     'credits'=>2,'marks'=>85,'grade'=>'A-','points'=>3.7],
        ['code'=>'CS102',  'name'=>'Digital Logic Design',      'credits'=>3,'marks'=>79,'grade'=>'B+','points'=>3.3],
    ]],
    ['name'=>'Semester 2','session'=>'2023–2024','status'=>'Completed','gpa'=>3.65,'subjects'=>[
        ['code'=>'CS201', 'name'=>'Data Structures',            'credits'=>3,'marks'=>84,'grade'=>'A-','points'=>3.7],
        ['code'=>'MATH201','name'=>'Calculus II',               'credits'=>3,'marks'=>76,'grade'=>'B', 'points'=>3.0],
        ['code'=>'CS202', 'name'=>'Object Oriented Programming','credits'=>3,'marks'=>90,'grade'=>'A', 'points'=>4.0],
        ['code'=>'CS203', 'name'=>'Computer Organization',      'credits'=>3,'marks'=>72,'grade'=>'B', 'points'=>3.0],
        ['code'=>'HUM101','name'=>'Islamic Studies',            'credits'=>2,'marks'=>88,'grade'=>'A-','points'=>3.7],
    ]],
    ['name'=>'Semester 3','session'=>'2024–2025','status'=>'In Progress','gpa'=>null,'subjects'=>[
        ['code'=>'CS301','name'=>'Database Systems',    'credits'=>3,'marks'=>null,'grade'=>'—','points'=>null],
        ['code'=>'MATH202','name'=>'Calculus III',      'credits'=>3,'marks'=>null,'grade'=>'—','points'=>null],
        ['code'=>'CS302','name'=>'Software Engineering','credits'=>3,'marks'=>null,'grade'=>'—','points'=>null],
        ['code'=>'PHY201','name'=>'Physics Lab',        'credits'=>2,'marks'=>null,'grade'=>'—','points'=>null],
    ]],
];
@endphp

{{-- Student Header --}}
<div class="bg-white rounded-xl border border-gray-200 p-5 mb-5 flex items-center gap-4">
    <div class="w-14 h-14 rounded-full bg-indigo-50 flex items-center justify-center text-xl font-bold text-indigo-600">{{$student['avatar']}}</div>
    <div>
        <div class="font-bold text-gray-900">{{$student['name']}}</div>
        <div class="text-xs text-gray-500 mt-0.5">{{$student['id']}} · {{$student['course']}}</div>
        <div class="text-xs text-gray-400 mt-0.5">Batch {{$student['batch']}} · {{$student['dept']}}</div>
    </div>
</div>

@foreach($semesters as $sem)
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden mb-4">
    <div class="px-5 py-3 bg-gray-50 border-b border-gray-200 flex items-center justify-between">
        <div>
            <span class="font-bold text-gray-900">{{$sem['name']}}</span>
            <span class="text-xs text-gray-500 ml-2">{{$sem['session']}}</span>
        </div>
        <div class="flex items-center gap-3">
            @if($sem['gpa'])
            <span class="font-bold text-blue-600">GPA: {{$sem['gpa']}}</span>
            @endif
            <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $sem['status']==='Completed' ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700' }}">{{$sem['status']}}</span>
        </div>
    </div>
    <table>
        <thead><tr><th>Code</th><th>Subject</th><th class="text-center">Credits</th><th class="text-center">Marks</th><th class="text-center">Grade</th><th class="text-center">Points</th></tr></thead>
        <tbody>
        @foreach($sem['subjects'] as $s)
        <tr>
            <td class="font-mono text-xs font-bold text-blue-600">{{$s['code']}}</td>
            <td class="font-semibold text-gray-900 text-sm">{{$s['name']}}</td>
            <td class="text-center text-gray-700">{{$s['credits']}}</td>
            <td class="text-center font-bold {{ $s['marks'] ? ($s['marks']>=80?'text-green-600':($s['marks']>=60?'text-amber-500':'text-red-500')) : 'text-gray-400' }}">{{$s['marks'] ?? '—'}}</td>
            <td class="text-center"><span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $s['grade']!=='—' ? 'bg-indigo-100 text-indigo-700' : 'bg-gray-100 text-gray-400' }}">{{$s['grade']}}</span></td>
            <td class="text-center font-bold text-gray-700">{{$s['points'] ?? '—'}}</td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endforeach
@endsection
