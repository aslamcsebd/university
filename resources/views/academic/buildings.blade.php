@extends('layouts.academic')
@section('title','Buildings')
@section('heading','Buildings')
@section('header-actions')
<button class="btn btn-primary" onclick="openModal('modal-add')">+ New Building</button>
@endsection
@section('content')
@php
$buildings = [
    ['id'=>1,'code'=>'BLK-A','name'=>'Block A','campus'=>'Main Campus','floors'=>4,'rooms'=>8,'status'=>'Active'],
    ['id'=>2,'code'=>'BLK-B','name'=>'Block B','campus'=>'Main Campus','floors'=>3,'rooms'=>6,'status'=>'Active'],
    ['id'=>3,'code'=>'BLK-C','name'=>'Block C','campus'=>'Main Campus','floors'=>2,'rooms'=>4,'status'=>'Active'],
    ['id'=>4,'code'=>'SCI',  'name'=>'Science Block','campus'=>'Main Campus','floors'=>3,'rooms'=>5,'status'=>'Active'],
    ['id'=>5,'code'=>'ADM',  'name'=>'Admin Block','campus'=>'Main Campus','floors'=>5,'rooms'=>3,'status'=>'Active'],
    ['id'=>6,'code'=>'ANN',  'name'=>'Annex Building','campus'=>'North Campus','floors'=>2,'rooms'=>4,'status'=>'Inactive'],
];
@endphp
<div class="flex gap-5 items-start">
    {{-- Tips --}}
    <div class="w-56 flex-shrink-0 flex flex-col gap-3">
        <div class="bg-indigo-950 rounded-xl p-5 text-white">
            <div class="text-sm font-bold mb-3">💡 Buildings</div>
            <p class="text-xs text-indigo-200 leading-relaxed mb-2">A <strong class="text-white">Building</strong> is a physical structure on campus — e.g. <em>Block A</em> or <em>Science Block</em>.</p>
            <p class="text-xs text-indigo-200 leading-relaxed">Buildings contain <strong class="text-white">Rooms</strong> which are assigned to timetable slots.</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <div class="text-xs font-bold text-indigo-950 mb-2">📊 Summary</div>
            @php $total=count($buildings);$active=count(array_filter($buildings,fn($b)=>$b['status']==='Active'));$totalRooms=array_sum(array_column($buildings,'rooms')); @endphp
            @foreach([['Buildings',$total,'text-indigo-600'],['Active',$active,'text-green-600'],['Total Rooms',$totalRooms,'text-amber-500']] as [$l,$v,$c])
            <x-stat-card :value="$v" :label="$l" :accent="$c" :compact="true" class="mb-2" />
            @endforeach
        </div>
        <div class="bg-green-50 border border-green-200 rounded-xl p-3.5">
            <div class="text-xs font-bold text-green-900 mb-1.5">✅ Flow</div>
            <p class="text-xs text-green-800 leading-relaxed"><strong>Building</strong> → <strong>Rooms</strong> → <strong>Timetable Slots</strong></p>
        </div>
    </div>
    {{-- Cards + Table --}}
    <div class="flex-1 flex flex-col gap-4">
        {{-- Building cards --}}
        <div class="grid grid-cols-[repeat(auto-fill,minmax(160px,1fr))] gap-3">
            @foreach($buildings as $b)
            <div class="bg-white rounded-xl border border-gray-200 p-4">
                <div class="text-xs font-extrabold font-mono text-indigo-600 mb-1.5">{{ $b['code'] }}</div>
                <div class="text-sm font-bold text-gray-900 mb-1">{{ $b['name'] }}</div>
                <div class="text-xs text-gray-400 mb-2.5">{{ $b['campus'] }}</div>
                <div class="flex justify-between text-xs">
                    <span class="text-gray-500">🏢 {{ $b['floors'] }} floors</span>
                    <span class="font-bold text-indigo-600">{{ $b['rooms'] }} rooms</span>
                </div>
                <div class="mt-2.5">
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-bold {{ $b['status']==='Active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                        <span class="w-1.5 h-1.5 rounded-full {{ $b['status']==='Active' ? 'bg-green-500' : 'bg-red-500' }} inline-block"></span>
                        {{ $b['status'] }}
                    </span>
                </div>
            </div>
            @endforeach
        </div>
        {{-- Table --}}
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-200 flex items-center justify-between">
                <span class="text-base font-bold text-indigo-950">{{ count($buildings) }} Buildings</span>
                <input class="form-input w-56" placeholder="Search buildings…" type="text">
            </div>
            <table>
                <thead><tr><th>Code</th><th>Building Name</th><th>Campus</th><th>Floors</th><th>Rooms</th><th>Status</th><th class="row-action-heading">Actions</th></tr></thead>
                <tbody>
                @foreach($buildings as $b)
                <tr>
                    <td class="font-extrabold font-mono text-indigo-600">{{ $b['code'] }}</td>
                    <td class="font-bold text-gray-900">{{ $b['name'] }}</td>
                    <td class="text-xs text-gray-500">{{ $b['campus'] }}</td>
                    <td>{{ $b['floors'] }}</td>
                    <td><a href="/academic/rooms" class="font-bold text-indigo-600 no-underline hover:underline">{{ $b['rooms'] }} <span class="text-xs text-gray-400 font-normal">rooms</span></a></td>
                    <td>
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold {{ $b['status']==='Active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ $b['status']==='Active' ? 'bg-green-500' : 'bg-red-500' }} inline-block"></span>
                            {{ $b['status'] }}
                        </span>
                    </td>
                    <td class="row-action-cell"><div class="row-actions"><x-row-action icon="edit" label="Edit" onclick="openModal('modal-edit')" /><x-row-action icon="delete" label="Delete" type="submit" /></div></td>
                </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
{{-- Add --}}
<div id="modal-add" data-modal style="display:none;" class="modal"><div class="modal-box">
    <div class="flex items-center gap-2.5 mb-5"><div class="w-9 h-9 bg-indigo-50 rounded-lg flex items-center justify-center text-lg">🏢</div><h2 class="text-base font-bold text-indigo-950 m-0">New Building</h2></div>
    <div class="grid gap-3.5">
        <div><label class="form-label">Campus / Organisation <span class="text-red-500">*</span></label><select class="form-select"><option>Main Campus</option><option>North Campus</option><option>South Campus</option></select></div>
        <div class="grid grid-cols-[1fr_2fr] gap-3">
            <div><label class="form-label">Building Code <span class="text-red-500">*</span></label><input class="form-input font-mono font-bold" placeholder="e.g. BLK-A"></div>
            <div><label class="form-label">Building Name <span class="text-red-500">*</span></label><input class="form-input" placeholder="e.g. Block A"></div>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div><label class="form-label">Number of Floors</label><input class="form-input" type="number" min="1" placeholder="e.g. 4"></div>
            <div><label class="form-label">Status</label><select class="form-select"><option>Active</option><option>Inactive</option></select></div>
        </div>
    </div>
    <div class="flex justify-end gap-2.5 mt-6"><button class="btn btn-secondary" onclick="closeModal()">Cancel</button><button class="btn btn-primary">Create Building</button></div>
</div></div>
{{-- Edit --}}
<div id="modal-edit" data-modal style="display:none;" class="modal"><div class="modal-box">
    <div class="flex items-center gap-2.5 mb-5"><div class="w-9 h-9 bg-indigo-50 rounded-lg flex items-center justify-center text-lg">✏️</div><h2 class="text-base font-bold text-indigo-950 m-0">Edit Building</h2></div>
    <div class="grid gap-3.5">
        <div class="grid grid-cols-[1fr_2fr] gap-3">
            <div><label class="form-label">Building Code</label><input class="form-input font-mono font-bold" value="BLK-A"></div>
            <div><label class="form-label">Building Name</label><input class="form-input" value="Block A"></div>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div><label class="form-label">Floors</label><input class="form-input" type="number" value="4"></div>
            <div><label class="form-label">Status</label><select class="form-select"><option selected>Active</option><option>Inactive</option></select></div>
        </div>
    </div>
    <div class="flex justify-end gap-2.5 mt-6"><button class="btn btn-secondary" onclick="closeModal()">Cancel</button><button class="btn btn-primary">Save Changes</button></div>
</div></div>
@endsection
