@extends('layouts.academic')
@section('title', 'Staff Notes')
@section('heading', 'Staff Notes')
@section('header-actions')
    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">+ Add Note</a>
@endsection
@section('content')
@php
$notes = [
    ['staff'=>'Dr. Mitchell','id'=>'STF-001','note'=>'Nominated for Best Teacher Award 2025.','by'=>'Dean','date'=>'Jul 10, 2025','type'=>'Achievement','color'=>'text-green-600','bg'=>'bg-green-100'],
    ['staff'=>'Prof. Okafor','id'=>'STF-002','note'=>'Requested 2-week research leave in August.','by'=>'Admin','date'=>'Jul 11, 2025','type'=>'Leave','color'=>'text-amber-500','bg'=>'bg-amber-50'],
    ['staff'=>'Dr. Nair',   'id'=>'STF-003','note'=>'Published paper in IEEE journal.','by'=>'Dean','date'=>'Jul 12, 2025','type'=>'Publication','color'=>'text-blue-600','bg'=>'bg-blue-50'],
];
@endphp
<div class="flex flex-col gap-3.5">
@foreach($notes as $n)
<div class="bg-white rounded-xl border border-gray-200 p-5">
    <div class="flex items-start justify-between gap-3">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl {{$n['bg']}} flex items-center justify-center text-sm font-extrabold {{$n['color']}}">{{substr($n['staff'],0,2)}}</div>
            <div>
                <div class="text-sm font-bold text-gray-900">{{$n['staff']}} <span class="text-xs text-gray-400 font-normal">{{$n['id']}}</span></div>
                <div class="text-sm text-gray-600 mt-1">{{$n['note']}}</div>
                <div class="text-xs text-gray-400 mt-1.5">By {{$n['by']}} · {{$n['date']}}</div>
            </div>
        </div>
        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold whitespace-nowrap {{$n['bg']}} {{$n['color']}}">{{$n['type']}}</span>
    </div>
</div>
@endforeach
</div>
@endsection
