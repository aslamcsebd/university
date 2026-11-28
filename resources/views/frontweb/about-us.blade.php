@extends('layouts.academic')
@section('title', 'About Us')
@section('heading', 'About Us — Web Content')
@section('content')
<div class="max-w-2xl bg-white rounded-xl border border-gray-200 p-6">
    <form class="flex flex-col gap-4">
        <div><label class="form-label">Heading</label><input type="text" class="form-input" value="About Grand University"></div>
        <div><label class="form-label">Sub Heading</label><input type="text" class="form-input" value="Excellence in Education Since 1985"></div>
        <div><label class="form-label">Description</label><textarea class="form-input" rows="6">Grand University has been a beacon of academic excellence for over three decades. We offer world-class education across multiple disciplines with state-of-the-art facilities and experienced faculty.</textarea></div>
        <div><label class="form-label">Vision</label><textarea class="form-input" rows="3">To be a globally recognized institution of higher learning.</textarea></div>
        <div><label class="form-label">Mission</label><textarea class="form-input" rows="3">To provide quality education that empowers students to excel in their chosen fields.</textarea></div>
        <div><button type="submit" class="btn btn-primary">Save Content</button></div>
    </form>
</div>
@endsection
