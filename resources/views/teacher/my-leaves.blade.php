@extends('layouts.academic')
@section('title', 'My Leaves')
@section('heading', 'My Leaves')
@section('header-actions')
    <a href="/teacher/apply-leave" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">+ Apply Leave</a>
@endsection
@section('content')
@php
$leaves = [
    ['type'=>'Medical', 'from'=>'Jul 05, 2025','to'=>'Jul 06, 2025','days'=>2,'reason'=>'Doctor appointment','status'=>'Approved','applied'=>'Jul 03, 2025'],
    ['type'=>'Casual',  'from'=>'Jun 20, 2025','to'=>'Jun 20, 2025','days'=>1,'reason'=>'Personal work',      'status'=>'Approved','applied'=>'Jun 18, 2025'],
    ['type'=>'Personal','from'=>'May 10, 2025','to'=>'May 11, 2025','days'=>2,'reason'=>'Family function',    'status'=>'Rejected','applied'=>'May 08, 2025'],
    ['type'=>'Medical', 'from'=>'Apr 02, 2025','to'=>'Apr 03, 2025','days'=>2,'reason'=>'Fever and rest',     'status'=>'Approved','applied'=>'Apr 01, 2025'],
    ['type'=>'Casual',  'from'=>'Jul 18, 2025','to'=>'Jul 18, 2025','days'=>1,'reason'=>'Personal errand',    'status'=>'Pending', 'applied'=>'Jul 15, 2025'],
];
@endphp
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table>
        <thead><tr><th>Type</th><th>From</th><th>To</th><th>Days</th><th>Reason</th><th>Applied On</th><th>Status</th></tr></thead>
        <tbody>
        @foreach($leaves as $l)
        @php $colors=['Approved'=>'bg-green-100 text-green-700','Rejected'=>'bg-red-100 text-red-700','Pending'=>'bg-amber-100 text-amber-700']; @endphp
        <tr>
            <td class="font-semibold text-gray-900">{{$l['type']}}</td>
            <td class="text-gray-500">{{$l['from']}}</td>
            <td class="text-gray-500">{{$l['to']}}</td>
            <td class="text-center font-bold text-gray-900">{{$l['days']}}</td>
            <td class="text-gray-500 text-xs">{{$l['reason']}}</td>
            <td class="text-gray-400 text-xs">{{$l['applied']}}</td>
            <td><span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $colors[$l['status']] ?? 'bg-gray-100 text-gray-600' }}">{{$l['status']}}</span></td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
