@extends('layouts.academic')
@section('title', 'Marksheet Setting')
@section('heading', 'Marksheet Setting')
@section('content')
<div class="grid grid-cols-2 gap-5">
<div class="bg-white rounded-xl border border-gray-200 p-6">
    <div class="text-sm font-bold text-gray-900 mb-5">⚙ Marksheet Configuration</div>
    <div class="flex flex-col gap-4">
        <div><label class="form-label">Marksheet Title</label><input class="form-input" value="Academic Transcript"></div>
        <div><label class="form-label">Institution Name</label><input class="form-input" value="Grand University"></div>
        <div class="grid grid-cols-2 gap-3">
            <div><label class="form-label">Pass Mark (%)</label><input type="number" class="form-input" value="40"></div>
            <div><label class="form-label">Full Mark</label><input type="number" class="form-input" value="100"></div>
        </div>
        <div class="flex flex-col gap-2">
            <label class="form-label">Display Options</label>
            @foreach(['Show Class Rank','Show Principal Signature','Show GPA','Show Remarks'] as $opt)
            <label class="flex items-center gap-2 text-sm cursor-pointer"><input type="checkbox" {{ in_array($opt,['Show Class Rank','Show Principal Signature','Show GPA']) ? 'checked' : '' }}> {{$opt}}</label>
            @endforeach
        </div>
        <button class="btn btn-primary">Save Settings</button>
    </div>
</div>
<div class="bg-white rounded-xl border border-gray-200 p-6">
    <div class="text-sm font-bold text-gray-900 mb-5">🖨 Print Settings</div>
    <div class="flex flex-col gap-4">
        <div><label class="form-label">Paper Size</label><select class="form-select"><option>A4</option><option>A5</option><option>Letter</option></select></div>
        <div><label class="form-label">Orientation</label><select class="form-select"><option>Portrait</option><option>Landscape</option></select></div>
        <div><label class="form-label">Header Color</label><input type="color" class="form-input" value="#1e1b4b" style="height:40px;cursor:pointer;"></div>
        <div><label class="form-label">Footer Note</label><textarea class="form-input" rows="3">This is an official academic transcript issued by the institution.</textarea></div>
        <button class="btn btn-secondary">Preview</button>
    </div>
</div>
</div>
@endsection
