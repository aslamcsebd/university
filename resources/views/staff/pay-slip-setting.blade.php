@extends('layouts.academic')
@section('title', 'Pay Slip Setting')
@section('heading', 'Pay Slip Setting')
@section('content')
<div class="grid grid-cols-2 gap-5">
<div class="bg-white rounded-xl border border-gray-200 p-6">
    <div class="text-sm font-bold text-gray-900 mb-4">⚙️ Pay Slip Configuration</div>
    <div class="flex flex-col gap-3.5">
        <div><label class="form-label">Institution Name</label><input class="form-input" value="Academy University"></div>
        <div><label class="form-label">Institution Address</label><textarea class="form-input" rows="2">123 University Road, City</textarea></div>
        <div><label class="form-label">Logo URL</label><input class="form-input" placeholder="https://..."></div>
        <div><label class="form-label">Footer Note</label><textarea class="form-input" rows="2">This is a computer generated pay slip.</textarea></div>
        <div>
            <label class="form-label">Show Fields</label>
            <div class="flex flex-col gap-1.5 mt-1.5">
                @foreach(['Basic Salary','Allowances','Deductions','Tax','Net Pay','Bank Details','Signature'] as $item)
                <label class="flex items-center gap-2 text-sm cursor-pointer"><input type="checkbox" checked> {{$item}}</label>
                @endforeach
            </div>
        </div>
        <button class="btn btn-primary">Save Settings</button>
    </div>
</div>
<div class="bg-white rounded-xl border border-gray-200 p-6">
    <div class="text-sm font-bold text-gray-900 mb-4">Pay Slip Preview</div>
    <div class="border border-gray-200 rounded-lg overflow-hidden">
        <div class="bg-indigo-900 px-4 py-3.5">
            <div class="text-sm font-extrabold text-white">🎓 Academy University</div>
            <div class="text-xs text-indigo-300 mt-0.5">Pay Slip — July 2025</div>
        </div>
        <div class="p-4 text-xs">
            <div class="grid grid-cols-2 gap-2 mb-3">
                @foreach([['Employee','Dr. Mitchell'],['ID','STF-001'],['Designation','Professor'],['Department','CS'],['Month','July 2025'],['Bank A/C','****4521']] as $f)
                <div><div class="text-gray-400 text-xs">{{$f[0]}}</div><div class="font-semibold text-gray-900">{{$f[1]}}</div></div>
                @endforeach
            </div>
            <div class="border-t border-dashed border-gray-200 pt-2.5">
                @foreach([['Basic Salary','$5,000'],['Allowance','+$800'],['Tax','-$300'],['Net Pay','$5,500']] as $r)
                <div class="flex justify-between py-1 {{ $r[0]==='Net Pay' ? 'font-extrabold border-t border-gray-200 mt-1 pt-2' : '' }}">
                    <span class="text-gray-500">{{$r[0]}}</span>
                    <span class="font-semibold text-gray-900">{{$r[1]}}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
</div>
@endsection
