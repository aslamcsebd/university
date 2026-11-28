@extends('layouts.academic')
@section('title', 'Footer Pages')
@section('heading', 'Footer Pages')
@section('header-actions')
    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">+ Add Page</a>
@endsection
@section('content')
@php
$pages = [
    ['id'=>1,'title'=>'Privacy Policy',  'slug'=>'privacy-policy',  'last_updated'=>'2024-01-01','status'=>'Published'],
    ['id'=>2,'title'=>'Terms of Service','slug'=>'terms-of-service','last_updated'=>'2024-01-01','status'=>'Published'],
    ['id'=>3,'title'=>'Refund Policy',   'slug'=>'refund-policy',   'last_updated'=>'2024-01-01','status'=>'Published'],
    ['id'=>4,'title'=>'Cookie Policy',   'slug'=>'cookie-policy',   'last_updated'=>'2024-01-01','status'=>'Draft'],
    ['id'=>5,'title'=>'Disclaimer',      'slug'=>'disclaimer',      'last_updated'=>'2024-01-01','status'=>'Published'],
];
@endphp
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table>
        <thead><tr><th>#</th><th>Title</th><th>Slug</th><th>Last Updated</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
        @foreach($pages as $p)
        <tr>
            <td class="text-gray-400">{{$p['id']}}</td>
            <td class="font-bold text-gray-900">{{$p['title']}}</td>
            <td class="text-blue-600 text-xs">{{$p['slug']}}</td>
            <td class="text-gray-500 text-xs">{{$p['last_updated']}}</td>
            <td><span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $p['status']==='Published' ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700' }}">{{$p['status']}}</span></td>
            <td><div class="flex gap-3"><a href="#" class="text-xs text-blue-600 font-semibold">Edit</a><a href="#" class="text-xs text-red-500 font-semibold">Delete</a></div></td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
