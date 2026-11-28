@props(['records', 'columns', 'empty' => 'No records found.', 'actionsView' => null, 'actionData' => []])
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-200">
            <tr>
                @foreach($columns as $label => $field)
                    <th class="text-left px-5 py-3 font-medium text-gray-600">{{ $label }}</th>
                @endforeach
                <th class="text-left px-5 py-3 font-medium text-gray-600">Active</th>
                @if($actionsView)<th class="row-action-heading px-5 py-3 font-medium text-gray-600">Actions</th>@endif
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
        <div class="px-5 py-4 border-t border-gray-100">{{ $records->links() }}</div>
    @endif
</div>
