@extends('layouts.academic')
@section('title', 'Receipt Setting')
@section('heading', 'Receipt Setting')
@section('content')
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden max-w-2xl p-6">
    <form class="flex flex-col gap-4">
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Receipt Title</label>
            <input type="text" value="Fee Payment Receipt" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Institution Name</label>
            <input type="text" value="Grand University" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Footer Note</label>
            <textarea rows="3" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm resize-y focus:outline-none focus:ring-2 focus:ring-blue-500">This is a computer-generated receipt. No signature required.</textarea>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Receipt Prefix</label>
                <input type="text" value="RCP-" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Starting Number</label>
                <input type="number" value="1001" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
        </div>
        <div class="flex items-center gap-3">
            <input type="checkbox" id="show_logo" checked class="w-4 h-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
            <label for="show_logo" class="text-sm font-semibold text-gray-700">Show Logo on Receipt</label>
        </div>
        <div>
            <button type="submit" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">Save Settings</button>
        </div>
    </form>
</div>
@endsection
