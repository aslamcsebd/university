@extends('layouts.academic')
@section('title', 'Send Email')
@section('heading', 'Send Email')
@section('content')
<div class="max-w-2xl bg-white rounded-xl border border-gray-200 p-6">
    <form class="flex flex-col gap-4">
        <div><label class="form-label">Send To</label><select class="form-select"><option>All Students</option><option>All Staff</option><option>Specific Course</option><option>Individual</option></select></div>
        <div><label class="form-label">Subject</label><input type="text" class="form-input" placeholder="Email subject..."></div>
        <div><label class="form-label">Message</label><textarea class="form-input" rows="6" placeholder="Write your message here..."></textarea></div>
        <div class="flex gap-3">
            <button type="submit" class="btn btn-primary">Send Email</button>
            <button type="button" class="btn btn-secondary">Save Draft</button>
        </div>
    </form>
</div>
@endsection
