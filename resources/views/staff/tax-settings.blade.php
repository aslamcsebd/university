@extends('layouts.academic')
@section('title', 'Tax Settings')
@section('heading', 'Tax Settings')
@section('content')
<div class="grid grid-cols-2 gap-5">
<div class="bg-white rounded-xl border border-gray-200 p-6">
    <div class="text-sm font-bold text-gray-900 mb-4">⚙️ Tax Configuration</div>
    <div class="flex flex-col gap-3.5">
        <div><label class="form-label">Tax Name</label><input class="form-input" value="Income Tax"></div>
        <div><label class="form-label">Tax Rate (%)</label><input type="number" class="form-input" value="10"></div>
        <div><label class="form-label">Tax Type</label><select class="form-select"><option>Percentage</option><option>Fixed Amount</option></select></div>
        <div><label class="form-label">Apply To</label><select class="form-select"><option>All Staff</option><option>Professors Only</option><option>Lecturers Only</option></select></div>
        <div><label class="form-label">Minimum Taxable Salary</label><input type="number" class="form-input" value="2000"></div>
        <button class="btn btn-primary">Save Settings</button>
    </div>
</div>
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <div class="px-5 py-3.5 border-b border-gray-100 text-sm font-bold text-gray-900">Tax Slabs</div>
    <table>
        <thead><tr><th>Salary Range</th><th>Tax Rate</th><th class="row-action-heading">Actions</th></tr></thead>
        <tbody>
        @foreach([['$0 – $2,000','0%'],['$2,001 – $4,000','5%'],['$4,001 – $6,000','10%'],['$6,001+','15%']] as $t)
        <tr>
            <td class="font-semibold">{{$t[0]}}</td>
            <td><span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-50 text-blue-600">{{$t[1]}}</span></td>
            <td class="row-action-cell"><x-row-action icon="edit" label="Edit" href="#" /></td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
</div>
@endsection
