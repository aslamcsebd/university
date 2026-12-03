@props(['records', 'columns', 'empty' => 'No records found.', 'actionsView' => null, 'actionData' => []])
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table class="w-full text-[15px]">
        <thead class="bg-blue-50 dark:bg-slate-800 border-b border-blue-100 dark:border-slate-700">
            <tr>
                @foreach($columns as $label => $field)
                    <th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">{{ $label }}</th>
                @endforeach
                <th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Active</th>
                @if($actionsView)<th class="row-action-heading px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Actions</th>@endif
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($records as $record)
                <tr class="hover:bg-gray-50">
                    @foreach($columns as $field)
                        @php $value = data_get($record, $field); @endphp
                        <td class="px-5 py-3 text-gray-700">{{ $value instanceof \DateTimeInterface ? $value->format('d M Y') : ($value ?? '—') }}</td>
                    @endforeach
                    <td class="px-5 py-3 whitespace-nowrap"><x-record-status-switch :record="$record" /></td>
                    @if($actionsView)<td class="row-action-cell px-5 py-3">@include($actionsView, ['record' => $record] + $actionData)</td>@endif
                </tr>
            @empty
                <tr><td colspan="{{ count($columns) + ($actionsView ? 2 : 1) }}" class="px-5 py-10 text-center text-gray-400">{{ $empty }}</td></tr>
            @endforelse
        </tbody>
    </table>
    @if(method_exists($records, 'hasPages') && $records->hasPages())
        <div class="bg-blue-50 dark:bg-slate-800 px-5 py-4 border-t border-blue-100 dark:border-slate-700 text-base font-semibold text-blue-900 dark:text-blue-200">{{ $records->links() }}</div>
    @endif
</div>
