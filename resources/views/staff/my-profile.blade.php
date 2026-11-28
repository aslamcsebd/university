@extends('layouts.academic')
@section('title', 'My Profile')
@section('heading', 'My Profile')
@section('header-actions')
    <button onclick="openModal('modal-edit-profile')" class="btn btn-primary">✏ Edit Profile</button>
@endsection
@section('content')
@php
$staff=['name'=>'Dr. Sarah Mitchell','id'=>'STF-2019-0015','designation'=>'Associate Professor','dept'=>'Computer Science','email'=>'sarah.mitchell@university.edu','phone'=>'+1 (555) 234-5678','dob'=>'June 22, 1985','gender'=>'Female','blood'=>'A+','address'=>'18 Oak Avenue, Springfield, IL 62702','joined'=>'Aug 15, 2019','shift'=>'Morning','status'=>'Active','avatar'=>'SM','classes'=>4,'students'=>120,'experience'=>'6 yrs'];
$classes=[
    ['subject'=>'Data Structures',      'code'=>'CS201','batch'=>'2023','section'=>'A','students'=>32,'time'=>'Mon/Wed 9–10 AM'],
    ['subject'=>'Database Systems',     'code'=>'CS301','batch'=>'2022','section'=>'B','students'=>28,'time'=>'Tue/Thu 11–12 PM'],
    ['subject'=>'Software Engineering', 'code'=>'CS302','batch'=>'2022','section'=>'A','students'=>30,'time'=>'Fri 2–4 PM'],
    ['subject'=>'Algorithms',           'code'=>'CS401','batch'=>'2021','section'=>'C','students'=>30,'time'=>'Mon/Wed 2–3 PM'],
];
$leaves=[
    ['type'=>'Medical', 'from'=>'Jul 05','to'=>'Jul 06','days'=>2,'status'=>'Approved'],
    ['type'=>'Casual',  'from'=>'Jun 20','to'=>'Jun 20','days'=>1,'status'=>'Approved'],
    ['type'=>'Personal','from'=>'May 10','to'=>'May 11','days'=>2,'status'=>'Rejected'],
];
$activity=[
    ['icon'=>'📝','text'=>'Marks submitted — CS201 Mid-Term',   'time'=>'Today, 10:30 AM'],
    ['icon'=>'✅','text'=>'Attendance marked — CS301',           'time'=>'Today, 09:00 AM'],
    ['icon'=>'🏖','text'=>'Leave approved — Medical (2 days)',  'time'=>'Jul 05, 2025'],
    ['icon'=>'📋','text'=>'Assignment created — Binary Trees',  'time'=>'Jul 03, 2025'],
];
@endphp

{{-- Banner --}}
<div class="bg-blue-900 rounded-xl p-6 mb-6 flex items-center gap-5">
    <div class="relative flex-shrink-0">
        <div class="w-20 h-20 rounded-full bg-amber-100 flex items-center justify-center text-2xl font-bold text-amber-600 border-4 border-white/20">{{$staff['avatar']}}</div>
        <div class="absolute bottom-1 right-1 w-4 h-4 rounded-full bg-green-500 border-2 border-blue-900"></div>
    </div>
    <div class="flex-1">
        <div class="text-xl font-bold text-white">{{$staff['name']}}</div>
        <div class="text-xs text-blue-200 mt-1">{{$staff['id']}} · {{$staff['designation']}}</div>
        <div class="flex gap-2 mt-2 flex-wrap">
            @foreach([['🏛',$staff['dept']],['⏰',$staff['shift']],['📅','Joined '.$staff['joined']]] as $tag)
            <span class="text-xs font-semibold px-2.5 py-1 bg-white/10 text-blue-100 rounded-full">{{$tag[0]}} {{$tag[1]}}</span>
            @endforeach
        </div>
    </div>
    <div class="grid grid-cols-3 gap-3 flex-shrink-0">
        @foreach([[$staff['classes'],'Classes'],[$staff['students'],'Students'],[$staff['experience'],'Experience']] as $s)
        <x-stat-card :value="$s[0]" :label="$s[1]" :compact="true" />
        @endforeach
    </div>
</div>

<div class="grid grid-cols-3 gap-5">
    {{-- Personal Info --}}
    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <div class="text-sm font-bold text-gray-900 mb-4">👤 Personal Info</div>
        <div class="flex flex-col gap-3">
            @foreach([['Email',$staff['email']],['Phone',$staff['phone']],['Date of Birth',$staff['dob']],['Gender',$staff['gender']],['Blood Group',$staff['blood']],['Address',$staff['address']]] as $r)
            <div>
                <div class="text-xs text-gray-400">{{$r[0]}}</div>
                <div class="text-sm font-medium text-gray-900 mt-0.5">{{$r[1]}}</div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- My Classes --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-5 py-3 border-b border-gray-200"><span class="text-sm font-bold text-gray-900">📖 My Classes</span></div>
        <div class="divide-y divide-gray-100">
            @foreach($classes as $c)
            <div class="px-5 py-3">
                <div class="font-semibold text-gray-900 text-sm">{{$c['subject']}}</div>
                <div class="text-xs text-gray-500 mt-0.5">{{$c['code']}} · Batch {{$c['batch']}} · {{$c['section']}} · {{$c['students']}} students</div>
                <div class="text-xs text-gray-400 mt-0.5">{{$c['time']}}</div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Activity + Leaves --}}
    <div class="flex flex-col gap-4">
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="px-5 py-3 border-b border-gray-200"><span class="text-sm font-bold text-gray-900">🕐 Recent Activity</span></div>
            <div class="divide-y divide-gray-100">
                @foreach($activity as $a)
                <div class="px-5 py-2.5 flex items-start gap-3">
                    <span class="text-lg flex-shrink-0">{{$a['icon']}}</span>
                    <div>
                        <div class="text-xs text-gray-900">{{$a['text']}}</div>
                        <div class="text-xs text-gray-400 mt-0.5">{{$a['time']}}</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="px-5 py-3 border-b border-gray-200"><span class="text-sm font-bold text-gray-900">🏖 Recent Leaves</span></div>
            <table>
                <thead><tr><th>Type</th><th>Days</th><th>Status</th></tr></thead>
                <tbody>
                @foreach($leaves as $l)
                <tr>
                    <td class="text-sm font-semibold text-gray-900">{{$l['type']}}</td>
                    <td class="text-gray-500 text-xs">{{$l['from']}} – {{$l['to']}} ({{$l['days']}}d)</td>
                    <td><span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $l['status']==='Approved' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">{{$l['status']}}</span></td>
                </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div id="modal-edit-profile" data-modal class="modal" style="display:none;">
    <div class="modal-backdrop" onclick="closeModal()"></div>
    <div class="modal-box">
        <div class="modal-header"><span>Edit Profile</span><button onclick="closeModal()" style="background:none;border:none;font-size:20px;cursor:pointer;color:#94a3b8;">×</button></div>
        <div class="modal-body grid grid-cols-2 gap-3">
            <div><label class="form-label">Phone</label><input class="form-input" value="{{$staff['phone']}}"></div>
            <div><label class="form-label">Blood Group</label><input class="form-input" value="{{$staff['blood']}}"></div>
            <div class="col-span-2"><label class="form-label">Address</label><textarea class="form-input" rows="2">{{$staff['address']}}</textarea></div>
        </div>
        <div class="modal-footer">
            <button onclick="closeModal()" class="btn btn-secondary btn-sm">Cancel</button>
            <button class="btn btn-primary btn-sm">Save Changes</button>
        </div>
    </div>
</div>
@endsection
