@extends('layouts.academic')
@section('title', 'Online Application')
@section('heading', 'Online Application Settings')
@section('content')
<div class="max-w-lg bg-white rounded-xl border border-gray-200 p-6">
    <form class="flex flex-col gap-4">
        <label class="flex items-center gap-2 text-sm cursor-pointer"><input type="checkbox" id="app_open" checked> <span class="font-semibold text-gray-700">Applications Open</span></label>
        <div class="grid grid-cols-2 gap-3">
            <div><label class="form-label">Start Date</label><input type="date" class="form-input" value="2024-01-01"></div>
            <div><label class="form-label">End Date</label><input type="date" class="form-input" value="2024-03-31"></div>
        </div>
        <div><label class="form-label">Application Fee ($)</label><input type="number" class="form-input" value="50"></div>
        <div><label class="form-label">Instructions</label><textarea class="form-input" rows="4">Please fill all required fields accurately. Incomplete applications will not be processed.</textarea></div>
        <div><button type="submit" class="btn btn-primary">Save Settings</button></div>
    </form>
</div>
@endsection
