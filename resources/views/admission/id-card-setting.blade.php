@extends('layouts.academic')
@section('title', 'ID Card Setting')
@section('heading', 'ID Card Setting')
@section('content')
<div class="grid grid-cols-2 gap-5">
<div class="bg-white rounded-xl border border-gray-200 p-6">
    <div class="text-sm font-bold text-gray-900 mb-5">⚙ ID Card Configuration</div>
    <div class="flex flex-col gap-4">
        @foreach(['Institution Name','Institution Logo URL','Card Background Color','Card Text Color','Valid From Year','Valid To Year','Footer Text','Website URL'] as $f)
        <div><label class="form-label">{{$f}}</label><input class="form-input" placeholder="Enter {{$f}}"></div>
        @endforeach
        <div>
            <label class="form-label">Show Fields</label>
            <div class="flex flex-col gap-2 mt-2">
                @foreach(['Student ID','Course','Batch','Department','Photo','Barcode','QR Code'] as $opt)
                <label class="flex items-center gap-2 text-sm cursor-pointer"><input type="checkbox" checked> {{$opt}}</label>
                @endforeach
            </div>
        </div>
        <button class="btn btn-primary mt-2">Save Settings</button>
    </div>
</div>
<div>
    <p class="text-sm font-semibold text-gray-700 mb-3">Live Preview</p>
    <div class="bg-blue-900 rounded-2xl p-6 text-white shadow-lg">
        <div class="text-xs font-bold tracking-widest opacity-70 mb-4">🎓 ACADEMY — STUDENT ID</div>
        <div class="flex items-center gap-4 mb-4">
            <div class="w-16 h-16 rounded-full bg-white/20 flex items-center justify-center text-2xl font-bold">AJ</div>
            <div>
                <div class="text-lg font-bold">Student Name</div>
                <div class="text-xs opacity-70 mt-0.5">STU-XXXX · Course Name</div>
                <div class="text-xs opacity-70">Batch XXXX–XXXX</div>
            </div>
        </div>
        <div class="pt-3 border-t border-white/20 text-xs opacity-60">Valid: XXXX – XXXX · academy.edu</div>
    </div>
</div>
</div>
@endsection
