@extends('layouts.academic')
@section('title', 'Quick Assign')
@section('heading', 'Quick Assign Fees')
@section('content')
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden max-w-2xl p-6">
    <form class="flex flex-col gap-4">
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Student</label>
            <select class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option>Select Student</option>
                <option>Alice Johnson (STU-101)</option>
                <option>Bob Smith (STU-102)</option>
                <option>Carol White (STU-103)</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Fees Type</label>
            <select class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option>Select Fees Type</option>
                <option>Tuition Fee</option>
                <option>Exam Fee</option>
                <option>Library Fee</option>
                <option>Transport Fee</option>
            </select>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Amount ($)</label>
                <input type="number" placeholder="0.00" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Due Date</label>
                <input type="date" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Note</label>
            <textarea rows="3" placeholder="Optional note..." class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm resize-vertical focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
        </div>
        <div>
            <button type="submit" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">Assign Fee</button>
        </div>
    </form>
</div>
@endsection
