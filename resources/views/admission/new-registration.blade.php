@extends('layouts.academic')
@section('title', 'New Registration')
@section('heading', 'New Registration')
@section('content')
<div class="max-w-2xl">
<div class="bg-white rounded-xl border border-gray-200 p-6">
    <div class="text-sm font-bold text-gray-900 mb-5">📋 Student Registration Form</div>
    <div class="grid grid-cols-2 gap-4">
        @foreach([['First Name','text'],['Last Name','text'],['Email','email'],['Phone','text'],['Date of Birth','date'],['Gender','select']] as $f)
        <div>
            <label class="form-label">{{$f[0]}}</label>
            @if($f[1]==='select')
            <select class="form-select"><option>Male</option><option>Female</option><option>Other</option></select>
            @else
            <input type="{{$f[1]}}" class="form-input" placeholder="Enter {{$f[0]}}">
            @endif
        </div>
        @endforeach
        <div><label class="form-label">Course</label><select class="form-select"><option>B.Sc Computer Science</option><option>B.A English</option><option>B.Com Accounting</option></select></div>
        <div><label class="form-label">Semester</label><select class="form-select"><option>Semester 1</option><option>Semester 2</option><option>Semester 3</option></select></div>
        <div class="col-span-2"><label class="form-label">Address</label><textarea class="form-input" rows="3" placeholder="Full address"></textarea></div>
    </div>
    <div class="flex gap-3 mt-5">
        <button class="btn btn-primary">Submit Registration</button>
        <button class="btn btn-secondary">Reset</button>
    </div>
</div>
</div>
@endsection
