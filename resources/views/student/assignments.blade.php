@extends('layouts.academic')
@section('title', 'Assignments')
@section('heading', 'Assignments')
@section('header-actions')
    <span class="text-xs text-gray-400 px-2 py-1.5">Semester 1 · 2025</span>
@endsection
@section('content')
@php
$assignments = [
    ['id'=>'ASG-001','title'=>'Binary Tree Implementation','subject'=>'Data Structures',    'code'=>'CS201', 'staff'=>'Dr. Mitchell', 'assigned'=>'Jul 01','due'=>'Jul 15','marks'=>20,'obtained'=>null,'status'=>'Pending',  'priority'=>'High'],
    ['id'=>'ASG-002','title'=>'Integration Problems Set 3','subject'=>'Calculus II',         'code'=>'MATH202','staff'=>'Prof. Okafor','assigned'=>'Jul 03','due'=>'Jul 16','marks'=>15,'obtained'=>15,  'status'=>'Submitted','priority'=>'Normal'],
    ['id'=>'ASG-003','title'=>'Lab Report — Optics',       'subject'=>'Physics Lab',         'code'=>'PHY101', 'staff'=>'Dr. Nair',    'assigned'=>'Jul 05','due'=>'Jul 18','marks'=>25,'obtained'=>null,'status'=>'Pending',  'priority'=>'High'],
    ['id'=>'ASG-004','title'=>'ER Diagram Design',         'subject'=>'Database Systems',    'code'=>'CS301', 'staff'=>'Dr. Yusuf',   'assigned'=>'Jul 07','due'=>'Jul 20','marks'=>20,'obtained'=>null,'status'=>'Pending',  'priority'=>'Normal'],
    ['id'=>'ASG-005','title'=>'Use Case Diagram',          'subject'=>'Software Engineering','code'=>'CS302', 'staff'=>'Mr. Hargreaves','assigned'=>'Jun 20','due'=>'Jul 05','marks'=>15,'obtained'=>13,'status'=>'Graded',   'priority'=>'Normal'],
    ['id'=>'ASG-006','title'=>'Sorting Algorithm Analysis','subject'=>'Data Structures',    'code'=>'CS201', 'staff'=>'Dr. Mitchell', 'assigned'=>'Jun 15','due'=>'Jun 30','marks'=>20,'obtained'=>18,  'status'=>'Graded',   'priority'=>'Normal'],
];
$pending=count(array_filter($assignments,fn($a)=>$a['status']==='Pending'));
$submitted=count(array_filter($assignments,fn($a)=>$a['status']==='Submitted'));
$graded=array_filter($assignments,fn($a)=>$a['obtained']!==null);
$totalMarks=array_sum(array_column($assignments,'obtained'));
$totalPossible=array_sum(array_map(fn($a)=>$a['obtained']!==null?$a['marks']:0,$assignments));
@endphp
<div class="grid grid-cols-4 gap-4 mb-6">
    @foreach([['Total',count($assignments),'📋'],['Pending',$pending,'⏳'],['Submitted',$submitted,'📤'],['Avg Score',$totalPossible>0?round($totalMarks/$totalPossible*100).'%':'—','🎯']] as $s)
    <x-stat-card :value="$s[1]" :label="$s[0]" :symbol="$s[2]" accent="text-gray-900" />
    @endforeach
</div>

<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <div class="px-5 py-3 border-b border-gray-200"><span class="font-semibold text-gray-900 text-sm">📋 All Assignments</span></div>
    <table>
        <thead><tr><th>ID</th><th>Title</th><th>Subject</th><th>Assigned</th><th>Due</th><th class="text-center">Marks</th><th>Priority</th><th>Status</th></tr></thead>
        <tbody>
        @foreach($assignments as $a)
        @php $statusClasses=['Pending'=>'bg-amber-100 text-amber-700','Submitted'=>'bg-blue-100 text-blue-700','Graded'=>'bg-green-100 text-green-700','Late'=>'bg-red-100 text-red-700']; @endphp
        <tr>
            <td class="font-bold text-blue-600 text-xs">{{$a['id']}}</td>
            <td>
                <div class="font-semibold text-gray-900 text-xs">{{$a['title']}}</div>
                <div class="text-xs text-gray-400 mt-0.5">{{$a['staff']}}</div>
            </td>
            <td><span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-indigo-100 text-indigo-700">{{$a['code']}}</span></td>
            <td class="text-gray-500 text-xs">{{$a['assigned']}}</td>
            <td class="text-xs font-semibold {{ $a['status']==='Pending' ? 'text-red-500' : 'text-gray-500' }}">{{$a['due']}}</td>
            <td class="text-center text-xs font-bold {{ $a['obtained']!==null ? 'text-green-600' : 'text-gray-400' }}">{{ $a['obtained']!==null ? $a['obtained'].'/'.$a['marks'] : '—/'.$a['marks'] }}</td>
            <td><span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $a['priority']==='High' ? 'bg-red-100 text-red-700' : 'bg-gray-100 text-gray-500' }}">{{$a['priority']}}</span></td>
            <td><span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $statusClasses[$a['status']] ?? 'bg-gray-100 text-gray-600' }}">{{$a['status']}}</span></td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
