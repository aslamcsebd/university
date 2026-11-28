@extends('layouts.academic')
@section('title', 'Features')
@section('heading', 'Features — Web Content')
@section('header-actions')
    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">+ Add Feature</a>
@endsection
@section('content')
@php
$features = [
    ['id'=>1,'icon'=>'🎓','title'=>'Expert Faculty',    'description'=>'Experienced professors from top institutions',          'order'=>1,'status'=>'Active'],
    ['id'=>2,'icon'=>'🏛','title'=>'Modern Campus',     'description'=>'State-of-the-art facilities and infrastructure',        'order'=>2,'status'=>'Active'],
    ['id'=>3,'icon'=>'📚','title'=>'Rich Library',      'description'=>'Extensive collection of books and digital resources',   'order'=>3,'status'=>'Active'],
    ['id'=>4,'icon'=>'🔬','title'=>'Research Labs',     'description'=>'Cutting-edge research and innovation centers',          'order'=>4,'status'=>'Active'],
    ['id'=>5,'icon'=>'🌍','title'=>'Global Connections','description'=>'International partnerships and exchange programs',       'order'=>5,'status'=>'Active'],
    ['id'=>6,'icon'=>'💼','title'=>'Career Support',    'description'=>'Dedicated placement and career guidance cell',          'order'=>6,'status'=>'Active'],
];
@endphp
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table>
        <thead><tr><th>Icon</th><th>Title</th><th>Description</th><th>Order</th><th>Status</th><th class="row-action-heading">Actions</th></tr></thead>
        <tbody>
        @foreach($features as $f)
        <tr>
            <td class="text-2xl">{{$f['icon']}}</td>
            <td class="font-bold text-gray-900">{{$f['title']}}</td>
            <td class="text-gray-500 text-xs">{{$f['description']}}</td>
            <td class="text-center font-bold text-gray-900">{{$f['order']}}</td>
            <td><span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-700">{{$f['status']}}</span></td>
            <td class="row-action-cell"><div class="row-actions"><x-row-action icon="edit" label="Edit" href="#" /><x-row-action icon="delete" label="Delete" href="#" /></div></td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
