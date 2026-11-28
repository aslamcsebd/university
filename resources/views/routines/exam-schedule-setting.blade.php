@extends('layouts.academic')
@section('title', 'Exam Schedule Setting')
@section('heading', 'Exam Schedule Setting')
@section('content')
<div class="grid grid-cols-2 gap-5">
<div class="bg-white rounded-xl border border-gray-200 p-6">
    <div class="text-sm font-bold text-gray-900 mb-5">⚙ Exam Schedule Configuration</div>
    <div class="flex flex-col gap-4">
        <div class="grid grid-cols-2 gap-3">
            <div><label class="form-label">Exam Start Time (Morning)</label><input type="time" class="form-input" value="09:00"></div>
            <div><label class="form-label">Exam Start Time (Afternoon)</label><input type="time" class="form-input" value="14:00"></div>
        </div>
        <div><label class="form-label">Default Exam Duration (hrs)</label><input type="number" class="form-input" value="3"></div>
        <div><label class="form-label">Gap Between Exams (days)</label><input type="number" class="form-input" value="1"></div>
        <div><label class="form-label">Seating Arrangement</label><select class="form-select"><option>Roll Number Order</option><option>Random</option><option>Alphabetical</option></select></div>
        <div>
            <label class="form-label">Allowed Items in Exam Hall</label>
            <div class="flex flex-col gap-2 mt-2">
                @foreach(['Pen/Pencil','Calculator (Non-programmable)','Ruler','Eraser','Water Bottle'] as $item)
                <label class="flex items-center gap-2 text-sm cursor-pointer"><input type="checkbox" checked> {{$item}}</label>
                @endforeach
            </div>
        </div>
        <button class="btn btn-primary">Save Settings</button>
    </div>
</div>
<div class="bg-white rounded-xl border border-gray-200 p-6">
    <div class="text-sm font-bold text-gray-900 mb-5">📋 Exam Slots</div>
    <div class="flex flex-col gap-3">
        @foreach([['Morning Slot','09:00 AM – 12:00 PM','3 hours','blue'],['Afternoon Slot','02:00 PM – 05:00 PM','3 hours','green'],['Short Slot','09:00 AM – 11:00 AM','2 hours','amber']] as $slot)
        @php $colors=['blue'=>'border-l-blue-500 bg-blue-50 text-blue-700','green'=>'border-l-green-500 bg-green-50 text-green-700','amber'=>'border-l-amber-500 bg-amber-50 text-amber-700']; @endphp
        <div class="px-4 py-3 rounded-lg border-l-4 {{ $colors[$slot[3]] }}">
            <div class="text-sm font-bold">{{$slot[0]}}</div>
            <div class="text-xs text-gray-500 mt-1">{{$slot[1]}} · {{$slot[2]}}</div>
        </div>
        @endforeach
    </div>
</div>
</div>
@endsection
