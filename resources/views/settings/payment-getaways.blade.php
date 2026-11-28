@extends('layouts.academic')
@section('title', 'Payment Getaways')
@section('heading', 'Payment Getaways')
@section('content')
@php
$gateways = [
    ['name'=>'Stripe',     'icon'=>'💳','enabled'=>true],
    ['name'=>'PayPal',     'icon'=>'🅿','enabled'=>true],
    ['name'=>'Razorpay',   'icon'=>'💰','enabled'=>false],
    ['name'=>'SSLCommerz', 'icon'=>'🔒','enabled'=>false],
];
@endphp
<div class="flex flex-col gap-4 max-w-xl">
    @foreach($gateways as $g)
    <div class="bg-white rounded-xl border border-gray-200 p-4 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <span class="text-2xl">{{$g['icon']}}</span>
            <div>
                <div class="font-bold text-gray-900">{{$g['name']}}</div>
                <div class="text-xs text-gray-400">Payment gateway integration</div>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $g['enabled'] ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">{{$g['enabled']?'Enabled':'Disabled'}}</span>
            <a href="#" class="text-xs text-blue-600 font-semibold">Configure</a>
        </div>
    </div>
    @endforeach
</div>
@endsection
