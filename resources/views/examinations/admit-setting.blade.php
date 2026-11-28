@extends('layouts.academic')
@section('title', 'Admit Setting')
@section('heading', 'Admit Setting')
@section('content')
<div class="grid grid-cols-2 gap-5">
<div class="bg-white rounded-xl border border-gray-200 p-6">
    <div class="text-sm font-bold text-gray-900 mb-5">⚙ Admit Card Configuration</div>
    <div class="flex flex-col gap-4">
        <div><label class="form-label">Institution Name</label><input class="form-input" value="Academy University"></div>
        <div><label class="form-label">Exam Title</label><input class="form-input" value="Mid-Term Examination 2025"></div>
        <div><label class="form-label">Header Note</label><textarea class="form-input" rows="2">This card must be presented at the examination hall.</textarea></div>
        <div><label class="form-label">Footer Note</label><textarea class="form-input" rows="2">No admit card = No entry. Mobile phones are strictly prohibited.</textarea></div>
        <div>
            <label class="form-label">Show Fields on Card</label>
            <div class="flex flex-col gap-2 mt-2">
                @foreach(['Student Photo','Roll Number','Course','Semester','Exam Schedule','Venue','Barcode','Signature Line'] as $item)
                <label class="flex items-center gap-2 text-sm cursor-pointer"><input type="checkbox" checked> {{$item}}</label>
                @endforeach
            </div>
        </div>
        <button class="btn btn-primary">Save Settings</button>
    </div>
</div>
<div class="bg-white rounded-xl border border-gray-200 p-6">
    <div class="text-sm font-bold text-gray-900 mb-5">🖨 Print Settings</div>
    <div class="flex flex-col gap-3">
        <div><label class="form-label">Paper Size</label><select class="form-select"><option>A4</option><option>A5</option><option>Letter</option></select></div>
        <div><label class="form-label">Cards Per Page</label><select class="form-select"><option>1</option><option>2</option><option>4</option></select></div>
        <div><label class="form-label">Border Style</label><select class="form-select"><option>Solid</option><option>Dashed</option><option>None</option></select></div>
        <div><label class="form-label">Header Color</label><input type="color" class="form-input" value="#1e1b4b" style="height:40px;cursor:pointer;"></div>
        <button class="btn btn-secondary">Preview</button>
    </div>
</div>
</div>
@endsection
