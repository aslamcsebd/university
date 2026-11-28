@extends('layouts.academic')
@section('title','Rooms')
@section('heading','Rooms')
@section('header-actions')
<button class="btn btn-primary" onclick="openModal('modal-add')">+ New Room</button>
@endsection
@section('content')
@php
$rooms = [
    ['id'=>1,'building'=>'Block A','building_code'=>'BLK-A','name'=>'Lecture Hall A','label'=>'Ground Floor','floor'=>'G','capacity'=>120,'type'=>'Lecture Hall','status'=>'Available'],
    ['id'=>2,'building'=>'Block A','building_code'=>'BLK-A','name'=>'Lecture Hall B','label'=>'Level 1','floor'=>'1','capacity'=>80,'type'=>'Lecture Hall','status'=>'Available'],
    ['id'=>3,'building'=>'Block A','building_code'=>'BLK-A','name'=>'Tutorial Room 1','label'=>'Level 2','floor'=>'2','capacity'=>30,'type'=>'Tutorial Room','status'=>'Available'],
    ['id'=>4,'building'=>'Block B','building_code'=>'BLK-B','name'=>'Computer Lab 1','label'=>'Level 2','floor'=>'2','capacity'=>40,'type'=>'Lab','status'=>'Available'],
    ['id'=>5,'building'=>'Block B','building_code'=>'BLK-B','name'=>'Computer Lab 2','label'=>'Level 2','floor'=>'2','capacity'=>40,'type'=>'Lab','status'=>'Maintenance'],
    ['id'=>6,'building'=>'Science Block','building_code'=>'SCI','name'=>'Physics Lab','label'=>'Level 1','floor'=>'1','capacity'=>30,'type'=>'Lab','status'=>'Available'],
    ['id'=>7,'building'=>'Admin Block','building_code'=>'ADM','name'=>'Seminar Room 1','label'=>'Level 3','floor'=>'3','capacity'=>25,'type'=>'Seminar Room','status'=>'Available'],
    ['id'=>8,'building'=>'Block C','building_code'=>'BLK-C','name'=>'Workshop Room','label'=>'Ground Floor','floor'=>'G','capacity'=>35,'type'=>'Workshop','status'=>'Available'],
];
$typeCls=['Lecture Hall'=>'bg-indigo-50 text-indigo-700','Lab'=>'bg-yellow-50 text-yellow-800','Tutorial Room'=>'bg-green-100 text-green-800','Seminar Room'=>'bg-purple-50 text-purple-800','Workshop'=>'bg-red-50 text-red-800'];
$statusCls=['Available'=>'bg-green-100 text-green-800 dot-green','Maintenance'=>'bg-yellow-50 text-yellow-800 dot-amber','Unavailable'=>'bg-red-100 text-red-800 dot-red'];
@endphp
<div class="flex gap-5 items-start">
    {{-- Tips --}}
    <div class="w-56 flex-shrink-0 flex flex-col gap-3">
        <div class="bg-indigo-950 rounded-xl p-5 text-white">
            <div class="text-sm font-bold mb-3">💡 Rooms</div>
            <p class="text-xs text-indigo-200 leading-relaxed mb-2">A <strong class="text-white">Room</strong> belongs to a <strong class="text-white">Building</strong>. It has a name, label/floor, capacity and type.</p>
            <p class="text-xs text-indigo-200 leading-relaxed">Rooms are assigned to <strong class="text-white">Timetable Slots</strong>. Room name and label are copied into each slot for historical accuracy.</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <div class="text-xs font-bold text-indigo-950 mb-2">📊 Summary</div>
            @php
                $total=count($rooms);
                $avail=count(array_filter($rooms,fn($r)=>$r['status']==='Available'));
                $maint=count(array_filter($rooms,fn($r)=>$r['status']==='Maintenance'));
                $totalCap=array_sum(array_column($rooms,'capacity'));
            @endphp
            @foreach([['Total Rooms',$total,'text-indigo-600'],['Available',$avail,'text-green-600'],['Maintenance',$maint,'text-amber-500'],['Total Capacity',$totalCap,'text-sky-500']] as [$l,$v,$c])
            <x-stat-card :value="$v" :label="$l" :accent="$c" :compact="true" class="mb-2" />
            @endforeach
        </div>
        <div class="bg-green-50 border border-green-200 rounded-xl p-3.5">
            <div class="text-xs font-bold text-green-900 mb-1.5">✅ Tip</div>
            <p class="text-xs text-green-800 leading-relaxed">Create <strong>Buildings</strong> first, then add rooms under each building with floor labels.</p>
        </div>
    </div>
    {{-- Table --}}
    <div class="flex-1">
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-200 flex items-center justify-between gap-3">
                <span class="text-base font-bold text-indigo-950">{{ count($rooms) }} Rooms</span>
                <div class="flex gap-2.5">
                    <select class="form-select w-40"><option>All Buildings</option><option>Block A</option><option>Block B</option><option>Science Block</option><option>Admin Block</option></select>
                    <select class="form-select w-36"><option>All Types</option><option>Lecture Hall</option><option>Lab</option><option>Tutorial Room</option><option>Seminar Room</option></select>
                    <select class="form-select w-32"><option>All Statuses</option><option>Available</option><option>Maintenance</option></select>
                    <input class="form-input w-40" placeholder="Search rooms…" type="text">
                </div>
            </div>
            <table>
                <thead><tr><th>Building</th><th>Room Name</th><th>Label / Floor</th><th>Type</th><th>Capacity</th><th>Status</th><th class="row-action-heading">Actions</th></tr></thead>
                <tbody>
                @foreach($rooms as $r)
                @php $tc=$typeCls[$r['type']]??'bg-gray-100 text-gray-600'; @endphp
                <tr>
                    <td>
                        <div class="font-bold text-indigo-600 text-xs font-mono">{{ $r['building_code'] }}</div>
                        <div class="text-xs text-gray-400">{{ $r['building'] }}</div>
                    </td>
                    <td class="font-bold text-gray-900">{{ $r['name'] }}</td>
                    <td>
                        <span class="bg-gray-100 text-gray-600 text-xs font-bold px-2 py-0.5 rounded">Floor {{ $r['floor'] }}</span>
                        <div class="text-xs text-gray-400 mt-0.5">{{ $r['label'] }}</div>
                    </td>
                    <td><span class="text-xs font-bold px-2.5 py-0.5 rounded-full {{ $tc }}">{{ $r['type'] }}</span></td>
                    <td>
                        <div class="flex items-center gap-1.5">
                            <div class="flex-1 max-w-[60px] h-1.5 bg-gray-100 rounded-full overflow-hidden"><div class="h-full bg-indigo-600 rounded-full" style="width:{{ min(100,round($r['capacity']/120*100)) }}%"></div></div>
                            <span class="text-sm font-bold text-gray-900">{{ $r['capacity'] }}</span>
                        </div>
                    </td>
                    <td>
                        @php
                            $sc = match($r['status']) { 'Available' => 'bg-green-100 text-green-800', 'Maintenance' => 'bg-yellow-50 text-yellow-800', default => 'bg-red-100 text-red-800' };
                            $dot = match($r['status']) { 'Available' => 'bg-green-500', 'Maintenance' => 'bg-amber-500', default => 'bg-red-500' };
                        @endphp
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold {{ $sc }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ $dot }} inline-block"></span>
                            {{ $r['status'] }}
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
    <div class="flex items-center gap-2.5 mb-5"><div class="w-9 h-9 bg-indigo-50 rounded-lg flex items-center justify-center text-lg">🏫</div><h2 class="text-base font-bold text-indigo-950 m-0">New Room</h2></div>
    <div class="grid gap-3.5">
        <div><label class="form-label">Building <span class="text-red-500">*</span></label><select class="form-select"><option>— Select Building —</option><option>Block A (BLK-A)</option><option>Block B (BLK-B)</option><option>Block C (BLK-C)</option><option>Science Block (SCI)</option><option>Admin Block (ADM)</option></select></div>
        <div class="grid grid-cols-[2fr_1fr] gap-3">
            <div><label class="form-label">Room Name <span class="text-red-500">*</span></label><input class="form-input" placeholder="e.g. Lecture Hall A"></div>
            <div><label class="form-label">Floor</label><input class="form-input" placeholder="e.g. G, 1, 2"></div>
        </div>
        <div><label class="form-label">Label / Description</label><input class="form-input" placeholder="e.g. Ground Floor, Near Main Entrance"></div>
        <div class="grid grid-cols-3 gap-3">
            <div><label class="form-label">Type</label><select class="form-select"><option>Lecture Hall</option><option>Lab</option><option>Tutorial Room</option><option>Seminar Room</option><option>Workshop</option></select></div>
            <div><label class="form-label">Capacity <span class="text-red-500">*</span></label><input class="form-input" type="number" placeholder="e.g. 80"></div>
            <div><label class="form-label">Status</label><select class="form-select"><option>Available</option><option>Maintenance</option><option>Unavailable</option></select></div>
        </div>
    </div>
    <div class="flex justify-end gap-2.5 mt-6"><button class="btn btn-secondary" onclick="closeModal()">Cancel</button><button class="btn btn-primary">Create Room</button></div>
</div></div>
{{-- Edit --}}
<div id="modal-edit" data-modal style="display:none;" class="modal"><div class="modal-box">
    <div class="flex items-center gap-2.5 mb-5"><div class="w-9 h-9 bg-indigo-50 rounded-lg flex items-center justify-center text-lg">✏️</div><h2 class="text-base font-bold text-indigo-950 m-0">Edit Room</h2></div>
    <div class="grid gap-3.5">
        <div><label class="form-label">Building</label><select class="form-select"><option selected>Block A (BLK-A)</option><option>Block B (BLK-B)</option></select></div>
        <div class="grid grid-cols-[2fr_1fr] gap-3">
            <div><label class="form-label">Room Name</label><input class="form-input" value="Lecture Hall A"></div>
            <div><label class="form-label">Floor</label><input class="form-input" value="G"></div>
        </div>
        <div><label class="form-label">Label</label><input class="form-input" value="Ground Floor"></div>
        <div class="grid grid-cols-3 gap-3">
            <div><label class="form-label">Type</label><select class="form-select"><option selected>Lecture Hall</option><option>Lab</option></select></div>
            <div><label class="form-label">Capacity</label><input class="form-input" type="number" value="120"></div>
            <div><label class="form-label">Status</label><select class="form-select"><option selected>Available</option><option>Maintenance</option></select></div>
        </div>
    </div>
    <div class="flex justify-end gap-2.5 mt-6"><button class="btn btn-secondary" onclick="closeModal()">Cancel</button><button class="btn btn-primary">Save Changes</button></div>
</div></div>
@endsection
