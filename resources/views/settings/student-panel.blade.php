@extends('layouts.academic')
@section('title', 'Student Panel Settings')
@section('heading', 'Student Panel Settings')
@section('content')
<div class="max-w-lg bg-white rounded-xl border border-gray-200 p-6">
    <form class="flex flex-col gap-4">
        <p class="text-sm font-semibold text-gray-700 mb-1">Visible Sections</p>
        @foreach(['Dashboard','Attendance','Exam Schedule','Results','Fees','Library','Downloads','Notices','Assignments','Apply Leave'] as $item)
        <label class="flex items-center gap-2 text-sm cursor-pointer"><input type="checkbox" checked> {{$item}}</label>
        @endforeach
        <div class="pt-2 border-t border-gray-100 mt-2">
            <button type="submit" class="btn btn-primary">Save Settings</button>
        </div>
    </form>
</div>
@endsection
