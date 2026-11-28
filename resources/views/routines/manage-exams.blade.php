@extends('layouts.academic')
@section('title', 'Manage Exams')
@section('heading', 'Manage Exams')
@section('header-actions')
    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">+ Add Exam</a>
@endsection
@section('content')
@php
$exams = [
    ['id'=>'EXM-001','name'=>'Mid-Term Exam 2025','type'=>'Mid-Term',    'program'=>'B.Sc CS',  'semester'=>'Sem 3','start'=>'Jul 18, 2025','end'=>'Jul 25, 2025','status'=>'Upcoming'],
    ['id'=>'EXM-002','name'=>'Final Exam 2025',   'type'=>'Final',       'program'=>'B.Sc CS',  'semester'=>'Sem 3','start'=>'Nov 10, 2025','end'=>'Nov 20, 2025','status'=>'Scheduled'],
    ['id'=>'EXM-003','name'=>'Mid-Term Exam 2025','type'=>'Mid-Term',    'program'=>'B.E Civil','semester'=>'Sem 4','start'=>'Jul 20, 2025','end'=>'Jul 28, 2025','status'=>'Upcoming'],
    ['id'=>'EXM-004','name'=>'Supplementary 2024','type'=>'Supplementary','program'=>'B.Com',   'semester'=>'Sem 5','start'=>'Aug 05, 2025','end'=>'Aug 10, 2025','status'=>'Scheduled'],
];
@endphp
<div class="grid grid-cols-4 gap-4 mb-6">
    @foreach([['Total Exams','4','📝'],['Upcoming','2','⏰'],['Scheduled','2','📅'],['Completed','8','✅']] as $s)
    <x-stat-card :value="$s[1]" :label="$s[0]" :symbol="$s[2]" accent="text-gray-900" />
    @endforeach
</div>
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table>
        <thead><tr><th>ID</th><th>Exam Name</th><th>Type</th><th>Program</th><th>Semester</th><th>Start</th><th>End</th><th>Status</th><th class="row-action-heading">Actions</th></tr></thead>
        <tbody>
        @foreach($exams as $e)
        @php $colors=['Upcoming'=>'bg-amber-100 text-amber-700','Scheduled'=>'bg-blue-100 text-blue-700','Completed'=>'bg-green-100 text-green-700']; @endphp
        <tr>
            <td class="font-bold text-blue-600">{{$e['id']}}</td>
            <td class="font-semibold text-gray-900">{{$e['name']}}</td>
            <td class="text-gray-500">{{$e['type']}}</td>
            <td class="text-gray-500">{{$e['program']}}</td>
            <td class="text-gray-500">{{$e['semester']}}</td>
            <td class="text-gray-500">{{$e['start']}}</td>
            <td class="text-gray-500">{{$e['end']}}</td>
            <td><span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $colors[$e['status']] ?? 'bg-gray-100 text-gray-600' }}">{{$e['status']}}</span></td>
            <td class="row-action-cell"><div class="row-actions"><x-row-action icon="edit" label="Edit" href="#" /><x-row-action icon="delete" label="Delete" href="#" /></div></td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
