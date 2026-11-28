@extends('layouts.academic')
@section('title', 'Content Types')
@section('heading', 'Content Types')
@section('header-actions')
    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">+ Add Type</a>
@endsection
@section('content')
<div class="grid grid-cols-3 gap-5">
<div class="col-span-2 bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table>
        <thead><tr><th>#</th><th>Type Name</th><th>Extension</th><th>Icon</th><th>Max Size</th><th>Files</th><th>Action</th></tr></thead>
        <tbody>
        @foreach([['1','PDF Document','pdf','📄','20 MB',48],['2','Video','mp4, avi','🎬','500 MB',12],['3','PowerPoint','ppt, pptx','📊','50 MB',24],['4','Word Document','doc, docx','📝','10 MB',36],['5','Image','jpg, png','🖼','5 MB',20],['6','Audio','mp3, wav','🎵','50 MB',8]] as $t)
        <tr>
            <td class="text-gray-400">{{$t[0]}}</td>
            <td class="font-semibold text-gray-900">{{$t[1]}}</td>
            <td><span class="px-1.5 py-0.5 bg-gray-100 rounded text-xs font-mono text-gray-600">{{$t[2]}}</span></td>
            <td class="text-2xl">{{$t[3]}}</td>
            <td class="text-gray-500">{{$t[4]}}</td>
            <td class="text-center font-bold text-gray-900">{{$t[5]}}</td>
            <td><div class="flex gap-3"><a href="#" class="text-xs text-blue-600 font-semibold">Edit</a><a href="#" class="text-xs text-red-500 font-semibold">Delete</a></div></td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
<div class="bg-white rounded-xl border border-gray-200 p-6">
    <div class="text-sm font-bold text-gray-900 mb-4">➕ Add Content Type</div>
    <div class="flex flex-col gap-3">
        <div><label class="form-label">Type Name</label><input class="form-input" placeholder="e.g. PDF Document"></div>
        <div><label class="form-label">Allowed Extensions</label><input class="form-input" placeholder="e.g. pdf, PDF"></div>
        <div><label class="form-label">Max File Size (MB)</label><input type="number" class="form-input" placeholder="20"></div>
        <div><label class="form-label">Icon (emoji)</label><input class="form-input" placeholder="📄"></div>
        <button class="btn btn-primary">Save</button>
    </div>
</div>
</div>
@endsection
