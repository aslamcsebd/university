@extends('layouts.academic')
@section('title', 'Contact Setting')
@section('heading', 'Contact Setting')
@section('content')
<div class="max-w-lg bg-white rounded-xl border border-gray-200 p-6">
    <form class="flex flex-col gap-4">
        <div><label class="form-label">Address</label><textarea class="form-input" rows="2">123 University Avenue, Academic City, AC 10001</textarea></div>
        <div class="grid grid-cols-2 gap-3">
            <div><label class="form-label">Phone</label><input type="text" class="form-input" placeholder="+1 234 567 8900"></div>
            <div><label class="form-label">Email</label><input type="email" class="form-input" placeholder="info@university.edu"></div>
        </div>
        <div><label class="form-label">Google Maps Embed URL</label><input type="text" class="form-input" placeholder="https://maps.google.com/..."></div>
        <div><button type="submit" class="btn btn-primary">Save Settings</button></div>
    </form>
</div>
@endsection
