@extends('layouts.academic')
@section('title', 'Token Settings')
@section('heading', 'Token Settings')
@section('content')
<div class="bg-white rounded-xl border border-gray-200 p-6 max-w-xl">
    <form class="flex flex-col gap-4">
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Token Prefix</label>
            <input type="text" value="TKN-" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Starting Number</label>
                <input type="number" value="1" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Reset Daily</label>
                <select class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option>Yes</option>
                    <option>No</option>
                </select>
            </div>
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Token Validity (minutes)</label>
            <input type="number" value="60" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
        </div>
        <div>
            <button type="submit" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">Save Settings</button>
        </div>
    </form>
</div>
@endsection
