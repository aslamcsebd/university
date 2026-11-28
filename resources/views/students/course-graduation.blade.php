@extends('layouts.academic')
@section('title', 'Course Graduation')
@section('heading', 'Course Graduation')

@section('header-actions')
    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">🎓 Process Graduation</a>
@endsection

@section('content')
@php
$students = [
    ['id'=>'STU-003','name'=>'Ravi Kumar',  'course'=>'B.Com Accounting',      'batch'=>'2022-25','cgpa'=>'3.65','credits'=>120,'status'=>'Eligible'],
    ['id'=>'STU-006','name'=>'Priya Sharma','course'=>'B.Sc Mathematics',       'batch'=>'2022-25','cgpa'=>'3.82','credits'=>120,'status'=>'Eligible'],
    ['id'=>'STU-007','name'=>'Tom Baker',   'course'=>'B.A English Literature', 'batch'=>'2022-25','cgpa'=>'2.90','credits'=>115,'status'=>'Incomplete'],
];
@endphp
<div class="grid grid-cols-3 gap-4 mb-6">
    @foreach([['Eligible','2','🎓'],['Incomplete','1','⚠️'],['Graduated','187','✅']] as $s)
    <x-stat-card :value="$s[1]" :label="$s[0]" :symbol="$s[2]" accent="text-gray-900" />
    @endforeach
</div>
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table>
        <thead><tr><th><input type="checkbox"></th><th>ID</th><th>Name</th><th>Course</th><th>Batch</th><th>CGPA</th><th>Credits</th><th>Status</th><th class="row-action-heading">Actions</th></tr></thead>
        <tbody>
        @foreach($students as $s)
        <tr>
            <td class="px-5 py-3"><input type="checkbox"></td>
            <td class="px-5 py-3 font-bold text-blue-600">{{$s['id']}}</td>
            <td class="px-5 py-3 font-semibold">{{$s['name']}}</td>
            <td class="px-5 py-3 text-gray-500 text-sm">{{$s['course']}}</td>
            <td class="px-5 py-3 text-gray-500 text-sm">{{$s['batch']}}</td>
            <td class="px-5 py-3 font-bold">{{$s['cgpa']}}</td>
            <td class="px-5 py-3 text-center">{{$s['credits']}}/120</td>
            <td class="px-5 py-3">
                @if($s['status']==='Eligible')
                    <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700">{{$s['status']}}</span>
                @else
                    <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-700">{{$s['status']}}</span>
                @endif
            </td>
            <td class="row-action-cell px-5 py-3"><x-row-action icon="approve" label="Process" show-label href="#" /></td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
