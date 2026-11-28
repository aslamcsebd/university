@extends('layouts.academic')
@section('title', 'Class Schedule Setting')
@section('heading', 'Class Schedule Setting')
@section('content')
<div class="grid grid-cols-2 gap-5">
<div class="bg-white rounded-xl border border-gray-200 p-6">
    <div class="text-sm font-bold text-gray-900 mb-5">⚙ Schedule Configuration</div>
    <div class="flex flex-col gap-4">
        <div class="grid grid-cols-2 gap-3">
            <div><label class="form-label">Working Days Start</label><select class="form-select"><option>Monday</option><option>Sunday</option></select></div>
            <div><label class="form-label">Working Days End</label><select class="form-select"><option>Friday</option><option>Saturday</option></select></div>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div><label class="form-label">School Start Time</label><input type="time" class="form-input" value="08:00"></div>
            <div><label class="form-label">School End Time</label><input type="time" class="form-input" value="17:00"></div>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div><label class="form-label">Period Duration (mins)</label><input type="number" class="form-input" value="60"></div>
            <div><label class="form-label">Break Duration (mins)</label><input type="number" class="form-input" value="15"></div>
        </div>
        <div><label class="form-label">Break Time</label><input type="time" class="form-input" value="12:00"></div>
        <div><label class="form-label">Max Classes Per Day</label><input type="number" class="form-input" value="6"></div>
        <button class="btn btn-primary">Save Settings</button>
    </div>
</div>
<div class="bg-white rounded-xl border border-gray-200 p-6">
    <div class="text-sm font-bold text-gray-900 mb-5">📅 Time Slots Preview</div>
    <div class="flex flex-col gap-2">
        @foreach(['08:00 – 09:00','09:00 – 10:00','10:00 – 11:00','11:00 – 12:00','12:00 – 12:15 (Break)','12:15 – 13:15','13:15 – 14:15','14:15 – 15:15'] as $i => $slot)
        @php $isBreak = str_contains($slot,'Break'); @endphp
        <div class="flex items-center gap-3 px-3 py-2 rounded-lg border {{ $isBreak ? 'bg-amber-50 border-amber-200' : 'bg-gray-50 border-gray-200' }}">
            <span class="text-xs font-bold {{ $isBreak ? 'text-amber-700' : 'text-gray-500' }} w-5">{{ $isBreak ? '☕' : ($i+1) }}</span>
            <span class="text-sm font-semibold {{ $isBreak ? 'text-amber-800' : 'text-gray-900' }}">{{$slot}}</span>
        </div>
        @endforeach
    </div>
</div>
</div>
@endsection
