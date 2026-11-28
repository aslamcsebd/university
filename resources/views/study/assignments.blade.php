@extends('layouts.academic')
@section('title', 'Assignments')
@section('heading', 'Assignments')
@section('header-actions')
    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">+ Create Assignment</a>
@endsection
@section('content')
@php
$assignments = [
    ['id'=>'ASN-001','title'=>'Binary Tree Implementation','subject'=>'CS201',  'staff'=>'Dr. Mitchell','given'=>'Jul 10','due'=>'Jul 17','submissions'=>38,'total'=>42,'status'=>'Active'],
    ['id'=>'ASN-002','title'=>'Integration Problems Set 3', 'subject'=>'MATH202','staff'=>'Prof. Okafor','given'=>'Jul 11','due'=>'Jul 18','submissions'=>30,'total'=>42,'status'=>'Active'],
    ['id'=>'ASN-003','title'=>'Lab Report – Optics',        'subject'=>'PHY101', 'staff'=>'Dr. Nair',   'given'=>'Jul 08','due'=>'Jul 15','submissions'=>42,'total'=>42,'status'=>'Closed'],
    ['id'=>'ASN-004','title'=>'ER Diagram Design',          'subject'=>'CS301',  'staff'=>'Dr. Yusuf',  'given'=>'Jul 12','due'=>'Jul 20','submissions'=>15,'total'=>42,'status'=>'Active'],
];
@endphp
<div class="grid grid-cols-3 gap-4 mb-6">
    @foreach([['Total','4','📋'],['Active','3','✅'],['Closed','1','🔒']] as $s)
    <x-stat-card :value="$s[1]" :label="$s[0]" :symbol="$s[2]" accent="text-gray-900" />
    @endforeach
</div>
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table>
        <thead><tr><th>ID</th><th>Title</th><th>Subject</th><th>Staff</th><th>Given</th><th>Due</th><th>Submissions</th><th>Status</th><th class="row-action-heading">Actions</th></tr></thead>
        <tbody>
        @foreach($assignments as $a)
        @php $pct=round($a['submissions']/$a['total']*100); @endphp
        <tr>
            <td class="font-bold text-blue-600">{{$a['id']}}</td>
            <td class="font-semibold text-gray-900">{{$a['title']}}</td>
            <td><span class="px-2 py-0.5 rounded bg-indigo-50 text-indigo-600 text-xs font-bold">{{$a['subject']}}</span></td>
            <td class="text-gray-500 text-xs">{{$a['staff']}}</td>
            <td class="text-gray-500">{{$a['given']}}</td>
            <td class="font-semibold text-gray-900">{{$a['due']}}</td>
            <td>
                <div class="flex items-center gap-2">
                    <div class="flex-1 h-1.5 bg-gray-100 rounded-full overflow-hidden"><div class="h-full bg-blue-500 rounded-full" style="width:{{$pct}}%"></div></div>
                    <span class="text-xs text-gray-500">{{$a['submissions']}}/{{$a['total']}}</span>
                </div>
            </td>
            <td><span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $a['status']==='Active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">{{$a['status']}}</span></td>
            <td class="row-action-cell"><div class="row-actions"><x-row-action icon="view" label="View" href="#" /><x-row-action icon="delete" label="Delete" href="#" /></div></td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
