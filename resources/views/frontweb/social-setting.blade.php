@extends('layouts.academic')
@section('title', 'Social Setting')
@section('heading', 'Social Setting')
@section('content')
<div class="max-w-lg bg-white rounded-xl border border-gray-200 p-6">
    <form class="flex flex-col gap-4">
        @foreach([['Facebook','🔵'],['Twitter / X','🐦'],['Instagram','📸'],['LinkedIn','💼'],['YouTube','▶'],['WhatsApp','💬']] as $s)
        <div><label class="form-label">{{$s[1]}} {{$s[0]}}</label><input type="url" class="form-input" placeholder="https://..."></div>
        @endforeach
        <div><button type="submit" class="btn btn-primary">Save Settings</button></div>
    </form>
</div>
@endsection
