<x-app-layout>
    <x-slot name="title">{{ $studentLeave ? 'Student Leave' : 'Staff Leave' }}</x-slot>
    <h1 class="mb-6 text-2xl font-bold text-gray-900">{{ $studentLeave ? 'Student Leave' : 'Staff Leave' }}</h1>
    @access($prefix.'.store')
        <details class="mb-5" @if($errors->any()) open @endif>
            <summary class="inline-block cursor-pointer rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Add Leave Application</summary>
            <div class="mt-3 rounded-xl border border-gray-200 bg-white p-5">
                @if($applicantOptions->isEmpty())
                    <p class="text-sm text-gray-600">The applicant needs an active linked user account.</p>
                @elseif($leaveTypes->isEmpty())
                    <p class="text-sm text-gray-600">An active leave type is required.</p>
                @else
                    <form method="POST" action="{{ route($prefix.'.store') }}" class="grid grid-cols-1 items-end gap-4 lg:grid-cols-3">
                        @csrf
                        <x-searchable-select id="leave-applicant" :search-url="route($prefix.'.index', ['person_options' => 1])" name="person_id" :label="$studentLeave ? 'Student' : 'Staff'" :options="$applicantOptions" :selected="old('person_id')" required />
                        <label class="text-sm text-gray-700">Leave type
                            <select name="leave_type_id" required class="mt-1 block w-full rounded-lg border-gray-300 text-sm">
                                <option value="">Choose a leave type</option>
                                @foreach($leaveTypes as $type)<option value="{{ $type->id }}" @selected(old('leave_type_id') === $type->id)>{{ $type->name }}</option>@endforeach
                            </select>
                        </label>
                        <label class="text-sm text-gray-700">From<input type="date" name="from_date" value="{{ old('from_date') }}" required class="mt-1 block w-full rounded-lg border-gray-300 text-sm"></label>
                        <label class="text-sm text-gray-700">To<input type="date" name="to_date" value="{{ old('to_date') }}" required class="mt-1 block w-full rounded-lg border-gray-300 text-sm"></label>
                        <label class="text-sm text-gray-700">Reason<input name="reason" value="{{ old('reason') }}" maxlength="2000" class="mt-1 block w-full rounded-lg border-gray-300 text-sm"></label>
                        <button type="submit" class="justify-self-start rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Save Application</button>
                    </form>
                @endif
            </div>
        </details>
    @endaccess
    <div class="bg-white rounded-xl border border-gray-200 p-4 mb-5">
        <form method="GET" class="flex flex-wrap gap-3">
            <select name="status" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">All Status</option>
                <option value="pending" {{ request('status')=='pending'?'selected':'' }}>Pending</option>
                <option value="approved" {{ request('status')=='approved'?'selected':'' }}>Approved</option>
                <option value="rejected" {{ request('status')=='rejected'?'selected':'' }}>Rejected</option>
            </select>
            <select name="leave_type" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">All Leave Types</option>
                @foreach($leaveTypes as $lt)<option value="{{ $lt->id }}" {{ request('leave_type')==$lt->id?'selected':'' }}>{{ $lt->name }}</option>@endforeach
            </select>
            <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded-lg text-sm">Filter</button>
            @if(request()->hasAny(['status','leave_type']))@access($prefix.'.index')
<a href="{{ route($prefix.'.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-sm hover:bg-gray-50">Clear</a>
@endaccess
@endif
        </form>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-5 py-3 font-medium text-gray-600">Applicant</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-600">Leave Type</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-600">From</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-600">To</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-600">Days</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-600">Status</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-600">Active</th><th class="text-right px-5 py-3 font-medium text-gray-600">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($applications as $app)
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3 font-medium text-gray-900">{{ $app->applicant?->name }}</td>
                    <td class="px-5 py-3 text-gray-500">{{ $app->leaveType?->name }}</td>
                    <td class="px-5 py-3 text-gray-500">{{ $app->from_date->format('d M Y') }}</td>
                    <td class="px-5 py-3 text-gray-500">{{ $app->to_date->format('d M Y') }}</td>
                    <td class="px-5 py-3 text-gray-700">{{ $app->days_count }}</td>
                    <td class="px-5 py-3">
                        @php $sc=['pending'=>'bg-yellow-100 text-yellow-700','approved'=>'bg-green-100 text-green-700','rejected'=>'bg-red-100 text-red-700']; @endphp
                        <span class="px-2 py-0.5 rounded-full text-xs {{ $sc[$app->status] ?? 'bg-gray-100 text-gray-600' }}">{{ ucfirst($app->status) }}</span>
                    </td>
                    <td class="px-5 py-3 whitespace-nowrap"><x-record-status-switch :record="$app" /></td><td class="px-5 py-3 text-right">
                        @if($app->status === 'pending')
                        <div class="flex items-center justify-end gap-1">
                            @access($prefix.'.approve')
                            <form method="POST" action="{{ route($prefix.'.approve', $app) }}">@csrf
                                <button type="submit" class="px-3 py-1 bg-green-600 text-white rounded-lg text-xs hover:bg-green-700">Approve</button>
                            </form>
                            @endaccess
                            @access($prefix.'.reject')
                            <form method="POST" action="{{ route($prefix.'.reject', $app) }}">@csrf
                                <button type="submit" class="px-3 py-1 bg-red-600 text-white rounded-lg text-xs hover:bg-red-700">Reject</button>
                            </form>
                            @endaccess
                        </div>
                        @else
                        <span class="text-xs text-gray-400">{{ $app->reviewed_at?->format('d M Y') }}</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="px-5 py-12 text-center text-gray-400">No leave applications found.</td></tr>
                @endforelse
            </tbody>
        </table>
        @if($applications->hasPages())<div class="px-5 py-4 border-t border-gray-100">{{ $applications->links() }}</div>@endif
    </div>
</x-app-layout>
