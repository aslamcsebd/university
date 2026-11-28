@extends('layouts.academic')
@section('title', 'Teacher Dashboard')
@section('heading', 'Teacher Dashboard')
@section('content')
@php
$classes = [
    ['subject'=>'Data Structures',      'code'=>'CS201','students'=>32,'next'=>'Mon 9 AM'],
    ['subject'=>'Database Systems',     'code'=>'CS301','students'=>28,'next'=>'Tue 11 AM'],
    ['subject'=>'Software Engineering', 'code'=>'CS302','students'=>30,'next'=>'Fri 2 PM'],
    ['subject'=>'Algorithms',           'code'=>'CS401','students'=>30,'next'=>'Mon 2 PM'],
];
$activity = [
    ['icon'=>'📝','text'=>'Marks submitted — CS201 Mid-Term',  'time'=>'Today, 10:30 AM'],
    ['icon'=>'✅','text'=>'Attendance marked — CS301',          'time'=>'Today, 9:00 AM'],
    ['icon'=>'📋','text'=>'Assignment created — Binary Trees',  'time'=>'Jul 03, 2025'],
    ['icon'=>'🏖','text'=>'Leave approved — Medical (2 days)',  'time'=>'Jul 01, 2025'],
];
@endphp
<div class="grid grid-cols-4 gap-4 mb-6">
    @foreach([['My Classes',4,'📖'],['My Students',120,'🎓'],['Pending Marks',2,'📝'],['Leave Balance','8d','🏖']] as $s)
    <x-stat-card :value="$s[1]" :label="$s[0]" :symbol="$s[2]" accent="text-gray-900" />
    @endforeach
</div>
<div class="grid gap-5" style="grid-template-columns:3fr 2fr;">
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-5 py-3 border-b border-gray-200 flex items-center justify-between">
            <span class="font-semibold text-gray-900 text-sm">📖 My Classes</span>
            <a href="/teacher/my-classes" class="text-xs text-blue-600 font-semibold">View All →</a>
        </div>
        <table>
            <thead><tr><th>Subject</th><th>Students</th><th>Next Class</th><th class="row-action-heading">Actions</th></tr></thead>
            <tbody>
            @foreach($classes as $c)
            <tr>
                <td>
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-lg bg-indigo-50 flex items-center justify-center text-xs font-bold text-indigo-600">{{substr($c['code'],0,2)}}</div>
                        <div>
                            <div class="font-semibold text-gray-900 text-sm">{{$c['subject']}}</div>
                            <div class="text-xs text-gray-400">{{$c['code']}}</div>
                        </div>
                    </div>
                </td>
                <td class="font-bold text-blue-600">{{$c['students']}}</td>
                <td class="text-gray-500 text-xs">{{$c['next']}}</td>
                <td class="row-action-cell"><x-row-action icon="edit" label="Mark Attendance" show-label href="/teacher/attendance" /></td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-5 py-3 border-b border-gray-200"><span class="font-semibold text-gray-900 text-sm">🕐 Recent Activity</span></div>
        <div class="divide-y divide-gray-100">
            @foreach($activity as $a)
            <div class="px-5 py-3 flex items-start gap-3">
                <span class="text-xl flex-shrink-0">{{$a['icon']}}</span>
                <div>
                    <div class="text-sm text-gray-900">{{$a['text']}}</div>
                    <div class="text-xs text-gray-400 mt-0.5">{{$a['time']}}</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
