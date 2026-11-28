<x-app-layout>
    <x-slot name="title">Exam Mark Ledger</x-slot>
    <div class="mb-6 flex items-center justify-between gap-4">
        <h1 class="text-2xl font-bold text-gray-900">Exam Mark Ledger</h1>
        <a href="#" class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">⬇ Export</a>
    </div>
@php
$students = [
    ['id'=>'STU-001','name'=>'Alex Johnson','cs201'=>78,'math202'=>82,'phy101'=>71,'cs301'=>88,'cs302'=>75],
    ['id'=>'STU-002','name'=>'Sara Ahmed',  'cs201'=>85,'math202'=>90,'phy101'=>80,'cs301'=>92,'cs302'=>88],
    ['id'=>'STU-003','name'=>'Ravi Kumar',  'cs201'=>62,'math202'=>70,'phy101'=>65,'cs301'=>74,'cs302'=>68],
    ['id'=>'STU-004','name'=>'Emily Clark', 'cs201'=>91,'math202'=>88,'phy101'=>85,'cs301'=>94,'cs302'=>90],
    ['id'=>'STU-005','name'=>'Omar Hassan', 'cs201'=>55,'math202'=>60,'phy101'=>58,'cs301'=>65,'cs302'=>62],
];
$subjects = ['CS201','MATH202','PHY101','CS301','CS302'];
@endphp
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <div class="px-5 py-3 border-b border-gray-200 flex gap-3">
        <select class="w-44 rounded-lg border-gray-300 text-sm"><option>Mid-Term 2025</option></select>
        <select class="w-44 rounded-lg border-gray-300 text-sm"><option>B.Sc CS — Sem 3</option></select>
    </div>
    <div class="overflow-x-auto">
    <table class="w-full text-sm [&_th]:px-5 [&_th]:py-3 [&_td]:px-5 [&_td]:py-3">
        <thead class="border-b border-gray-200 bg-gray-50 text-gray-600">
            <tr>
                <th class="text-left">Student</th>
                @foreach($subjects as $s)<th class="text-center">{{$s}}</th>@endforeach
                <th class="text-center">Total</th><th class="text-center">%</th><th class="text-center">Grade</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
        @foreach($students as $s)
        @php
            $marks=[$s['cs201'],$s['math202'],$s['phy101'],$s['cs301'],$s['cs302']];
            $total=array_sum($marks); $pct=round($total/500*100);
            $grade=$pct>=90?'A+':($pct>=80?'A':($pct>=70?'B+':($pct>=60?'B':($pct>=50?'C':'F'))));
            $pass=$pct>=60;
        @endphp
        <tr>
            <td><div class="font-semibold text-gray-900">{{$s['name']}}</div><div class="text-xs text-gray-400">{{$s['id']}}</div></td>
            @foreach($marks as $m)
            <td class="text-center font-semibold {{ $m>=50 ? 'text-gray-900' : 'text-red-500' }}">{{$m}}</td>
            @endforeach
            <td class="text-center font-bold text-gray-900">{{$total}}</td>
            <td class="text-center font-bold {{ $pass ? 'text-green-600' : 'text-red-500' }}">{{$pct}}%</td>
            <td class="text-center"><span class="px-2 py-0.5 rounded-full text-xs font-bold {{ $pass ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">{{$grade}}</span></td>
        </tr>
        @endforeach
        </tbody>
    </table>
    </div>
</div>
</x-app-layout>
