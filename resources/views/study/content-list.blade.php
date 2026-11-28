@extends('layouts.academic')
@section('title', 'Content List')
@section('heading', 'Content List')
@section('header-actions')
    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">+ Upload Content</a>
@endsection
@section('content')
@php
$contents = [
    ['id'=>'CNT-001','title'=>'Data Structures Lecture Notes Ch.1','subject'=>'CS201',  'type'=>'PDF',  'size'=>'2.4 MB','uploaded'=>'Jul 10, 2025','downloads'=>124],
    ['id'=>'CNT-002','title'=>'Calculus II Formula Sheet',          'subject'=>'MATH202','type'=>'PDF',  'size'=>'0.8 MB','uploaded'=>'Jul 11, 2025','downloads'=>98],
    ['id'=>'CNT-003','title'=>'Physics Lab Manual',                 'subject'=>'PHY101', 'type'=>'PDF',  'size'=>'5.1 MB','uploaded'=>'Jul 08, 2025','downloads'=>76],
    ['id'=>'CNT-004','title'=>'Database Design Tutorial Video',     'subject'=>'CS301',  'type'=>'Video','size'=>'145 MB','uploaded'=>'Jul 12, 2025','downloads'=>55],
    ['id'=>'CNT-005','title'=>'Software Engineering Slides',        'subject'=>'CS302',  'type'=>'PPT',  'size'=>'8.2 MB','uploaded'=>'Jul 09, 2025','downloads'=>88],
];
@endphp
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <div class="px-5 py-3 border-b border-gray-200 flex gap-3">
        <input placeholder="Search content..." class="form-input" style="max-width:260px;">
        <select class="form-select" style="width:140px;"><option>All Types</option><option>PDF</option><option>Video</option><option>PPT</option></select>
        <select class="form-select" style="width:160px;"><option>All Subjects</option></select>
    </div>
    <table>
        <thead><tr><th>ID</th><th>Title</th><th>Subject</th><th>Type</th><th>Size</th><th>Uploaded</th><th>Downloads</th><th class="row-action-heading">Actions</th></tr></thead>
        <tbody>
        @foreach($contents as $c)
        <tr>
            <td class="font-bold text-blue-600">{{$c['id']}}</td>
            <td class="font-semibold text-gray-900">{{$c['title']}}</td>
            <td><span class="px-2 py-0.5 rounded bg-indigo-50 text-indigo-600 text-xs font-bold">{{$c['subject']}}</span></td>
            <td><span class="px-2 py-0.5 rounded text-xs font-bold bg-gray-100 text-gray-700">{{$c['type']}}</span></td>
            <td class="text-gray-500">{{$c['size']}}</td>
            <td class="text-gray-500 text-xs">{{$c['uploaded']}}</td>
            <td class="text-center font-bold text-gray-900">{{$c['downloads']}}</td>
            <td class="row-action-cell"><div class="row-actions"><x-row-action icon="download" label="Download" show-label href="#" /><x-row-action icon="delete" label="Delete" href="#" /></div></td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
