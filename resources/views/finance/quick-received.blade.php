@extends('layouts.academic')
@section('title', 'Quick Received')
@section('heading', 'Quick Received Fees')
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
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Invoice / Fee</label>
            <select class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option>Select Invoice</option>
                <option>INV-001 — Tuition Fee $1,200</option>
                <option>INV-002 — Exam Fee $200</option>
            </select>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Amount Received ($)</label>
                <input type="number" placeholder="0.00" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Payment Method</label>
                <select class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option>Cash</option>
                    <option>Bank Transfer</option>
                    <option>Card</option>
                    <option>Online</option>
                </select>
            </div>
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Transaction ID</label>
            <input type="text" placeholder="Optional" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        <div>
            <button type="submit" class="inline-flex items-center gap-2 px-4 py-2 bg-green-600 text-white rounded-lg text-sm font-medium hover:bg-green-700">Record Payment</button>
        </div>
    </form>
</div>
@endsection
