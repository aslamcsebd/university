@extends('layouts.academic')
@section('title', 'Certificates')
@section('heading', 'Certificates')
@section('header-actions')
    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">+ Issue Certificate</a>
@endsection
@section('content')
@php
$certs = [
    ['id'=>'CERT-001','student'=>'Alice Johnson','type'=>'Degree Certificate',     'course'=>'B.Sc CS','issued'=>'2024-01-15','status'=>'Issued'],
    ['id'=>'CERT-002','student'=>'Carol White',  'type'=>'Degree Certificate',     'course'=>'B.Sc CS','issued'=>'2024-01-15','status'=>'Issued'],
    ['id'=>'CERT-003','student'=>'Bob Smith',    'type'=>'Provisional Certificate','course'=>'B.Com', 'issued'=>'—',         'status'=>'Pending'],
    ['id'=>'CERT-004','student'=>'Eva Green',    'type'=>'Migration Certificate',  'course'=>'B.A Eng','issued'=>'2024-01-10','status'=>'Issued'],
];
@endphp
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table>
        <thead><tr><th>ID</th><th>Student</th><th>Type</th><th>Course</th><th>Issued Date</th><th>Status</th><th class="row-action-heading">Actions</th></tr></thead>
        <tbody>
        @foreach($certs as $c)
        <tr>
            <td class="font-bold text-blue-600">{{$c['id']}}</td>
            <td class="font-semibold text-gray-900">{{$c['student']}}</td>
            <td class="text-gray-500">{{$c['type']}}</td>
            <td class="text-gray-500">{{$c['course']}}</td>
            <td class="text-gray-500 text-xs">{{$c['issued']}}</td>
            <td><span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $c['status']==='Issued' ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700' }}">{{$c['status']}}</span></td>
            <td class="row-action-cell"><x-row-action icon="print" label="Print" show-label href="#" /></td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
