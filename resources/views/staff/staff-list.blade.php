@extends('layouts.academic')
@section('title', 'Staff List')
@section('heading', 'Staff List')

@section('header-actions')
    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">+ Add Staff</a>
@endsection

@section('content')
@php
$staff = [
    ['id'=>'STF-001','name'=>'Dr. Mitchell',   'dept'=>'Computer Science','designation'=>'Professor',      'email'=>'mitchell@academy.edu','phone'=>'+1-555-0101','status'=>'Active','color'=>'text-blue-600','bg'=>'bg-blue-50'],
    ['id'=>'STF-002','name'=>'Prof. Okafor',   'dept'=>'Mathematics',     'designation'=>'Associate Prof', 'email'=>'okafor@academy.edu',  'phone'=>'+1-555-0102','status'=>'Active','color'=>'text-green-600','bg'=>'bg-green-50'],
    ['id'=>'STF-003','name'=>'Dr. Nair',       'dept'=>'Physics',         'designation'=>'Lecturer',       'email'=>'nair@academy.edu',    'phone'=>'+1-555-0103','status'=>'Active','color'=>'text-amber-500','bg'=>'bg-amber-50'],
    ['id'=>'STF-004','name'=>'Dr. Yusuf',      'dept'=>'Computer Science','designation'=>'Professor',      'email'=>'yusuf@academy.edu',   'phone'=>'+1-555-0104','status'=>'Active','color'=>'text-violet-600','bg'=>'bg-violet-50'],
    ['id'=>'STF-005','name'=>'Mr. Hargreaves', 'dept'=>'Computer Science','designation'=>'Lecturer',       'email'=>'hargreaves@academy.edu','phone'=>'+1-555-0105','status'=>'On Leave','color'=>'text-sky-600','bg'=>'bg-sky-50'],
];
@endphp
<div class="grid grid-cols-4 gap-4 mb-6">
    <x-stat-card value="24" label="Total Staff" symbol="👥" accent="text-gray-900" />
    <x-stat-card value="21" label="Active" symbol="✅" accent="text-gray-900" />
    <x-stat-card value="2" label="On Leave" symbol="🏖️" accent="text-gray-900" />
    <x-stat-card value="6" label="Departments" symbol="🏛️" accent="text-gray-900" />
</div>
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <div class="px-5 py-3.5 border-b border-gray-100 flex gap-2.5">
        <input placeholder="Search staff..." class="form-input max-w-xs">
        <select class="form-select w-48"><option>All Departments</option></select>
    </div>
    <table>
        <thead><tr><th>ID</th><th>Name</th><th>Department</th><th>Designation</th><th>Email</th><th>Phone</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
        @foreach($staff as $s)
        <tr>
            <td class="font-bold text-blue-600">{{$s['id']}}</td>
            <td>
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg {{$s['bg']}} flex items-center justify-center text-xs font-extrabold {{$s['color']}}">{{substr($s['name'],0,2)}}</div>
                    <span class="font-semibold">{{$s['name']}}</span>
                </div>
            </td>
            <td class="text-gray-500">{{$s['dept']}}</td>
            <td class="text-gray-500">{{$s['designation']}}</td>
            <td class="text-gray-500 text-xs">{{$s['email']}}</td>
            <td class="text-gray-500 text-xs">{{$s['phone']}}</td>
            <td><span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $s['status']==='Active' ? 'bg-green-100 text-green-800' : 'bg-amber-100 text-amber-800' }}">{{$s['status']}}</span></td>
            <td class="flex gap-2">
                <a href="#" class="text-xs text-blue-600 font-semibold hover:underline">View</a>
                <a href="#" class="text-xs text-amber-500 font-semibold hover:underline">Edit</a>
            </td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
