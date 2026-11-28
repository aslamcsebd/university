@extends('layouts.academic')
@section('title', 'Call To Action')
@section('heading', 'Call To Action — Web Content')
@section('content')
<div class="max-w-lg bg-white rounded-xl border border-gray-200 p-6">
    <form class="flex flex-col gap-4">
        <div><label class="form-label">Heading</label><input type="text" class="form-input" value="Start Your Journey Today"></div>
        <div><label class="form-label">Sub Text</label><input type="text" class="form-input" value="Join thousands of students building their future at Grand University"></div>
        <div class="grid grid-cols-2 gap-3">
            <div><label class="form-label">Button Text</label><input type="text" class="form-input" value="Apply Now"></div>
            <div><label class="form-label">Button URL</label><input type="url" class="form-input" value="/apply"></div>
        </div>
        <label class="flex items-center gap-2 text-sm cursor-pointer"><input type="checkbox" id="cta_active" checked> <span class="font-semibold text-gray-700">Show on Website</span></label>
        <div><button type="submit" class="btn btn-primary">Save Content</button></div>
    </form>
</div>
@endsection
