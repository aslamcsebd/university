@extends('layouts.academic')
@section('title', 'Send SMS')
@section('heading', 'Send SMS')
@section('content')
<div class="max-w-lg bg-white rounded-xl border border-gray-200 p-6">
    <form class="flex flex-col gap-4">
        <div><label class="form-label">Send To</label><select class="form-select"><option>All Students</option><option>All Staff</option><option>All Parents</option><option>Specific Course</option><option>Individual</option></select></div>
        <div>
            <label class="form-label">Message <span class="font-normal text-gray-400">(max 160 chars)</span></label>
            <textarea class="form-input" rows="4" maxlength="160" placeholder="Write your SMS message..."></textarea>
        </div>
        <label class="flex items-center gap-2 text-sm cursor-pointer"><input type="checkbox"> Schedule for later</label>
        <div><button type="submit" class="btn btn-primary">Send SMS</button></div>
    </form>
</div>
@endsection
