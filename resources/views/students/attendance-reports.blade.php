@extends('layouts.academic')
@section('title', 'Attendance Reports')
@section('heading', 'Attendance Reports')

@section('header-actions')
    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">⬇ Export Report</a>
@endsection

@section('content')
@php
$rows = [
    ['name'=>'Alex Johnson', 'id'=>'STU-001','course'=>'B.Sc CS',    'total'=>100,'present'=>88,'absent'=>12],
    ['name'=>'Sara Ahmed',   'id'=>'STU-002','course'=>'B.A English','total'=>100,'present'=>92,'absent'=>8],
    ['name'=>'Ravi Kumar',   'id'=>'STU-003','course'=>'B.Com',      'total'=>100,'present'=>75,'absent'=>25],
    ['name'=>'Emily Clark',  'id'=>'STU-004','course'=>'B.Sc Physics','total'=>100,'present'=>68,'absent'=>32],
    ['name'=>'Omar Hassan',  'id'=>'STU-005','course'=>'B.E Civil',  'total'=>100,'present'=>95,'absent'=>5],
];
@endphp
<div class="flex gap-2 mb-4">
    <select class="form-select" style="width:180px;"><option>All Courses</option></select>
    <select class="form-select" style="width:160px;"><option>All Semesters</option></select>
    <input type="month" class="form-input" style="width:160px;" value="2025-07">
    <button class="btn btn-primary">Filter</button>
</div>
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table>
        <thead><tr><th>Student</th><th>ID</th><th>Course</th><th>Total Classes</th><th>Present</th><th>Absent</th><th>Attendance %</th><th>Remark</th></tr></thead>
        <tbody>
        @foreach($rows as $r)
        @php $pct=round($r['present']/$r['total']*100); $c=$pct>=85?'#10b981':($pct>=75?'#f59e0b':'#ef4444'); @endphp
        <tr>
            <td class="px-5 py-3 font-semibold">{{$r['name']}}</td>
            <td class="px-5 py-3 font-bold text-blue-600">{{$r['id']}}</td>
            <td class="px-5 py-3 text-gray-500 text-sm">{{$r['course']}}</td>
            <td class="px-5 py-3 text-center">{{$r['total']}}</td>
            <td class="px-5 py-3 text-center font-bold text-emerald-600">{{$r['present']}}</td>
            <td class="px-5 py-3 text-center font-bold text-red-500">{{$r['absent']}}</td>
            <td class="px-5 py-3">
                <div class="flex items-center gap-2">
                    <div class="flex-1 h-1.5 bg-slate-100 rounded-full overflow-hidden"><div class="h-full rounded-full" style="width:{{$pct}}%;background:{{$c}};"></div></div>
                    <span class="text-xs font-extrabold min-w-[36px]" style="color:{{$c}};">{{$pct}}%</span>
                </div>
            </td>
            <td class="px-5 py-3">
                @if($pct>=85)
                    <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700">Excellent</span>
                @elseif($pct>=75)
                    <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700">Good</span>
                @else
                    <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-700">At Risk</span>
                @endif
            </td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
