@props(['record', 'resource' => null, 'hideLabel' => true])
@php
    $definition = $record instanceof \Illuminate\Database\Eloquent\Model
        ? \App\Support\RecordStatusRegistry::forModel($record, $resource) : null;
    $routeName = $definition['route'] ?? null;
    $active = $definition ? $record->isRecordActive() : false;
    $label = $record->name ?? $record->full_name ?? $record->title ?? $record->applicant_name ?? $record->receipt_no ?? 'record';
    if ($record instanceof \App\Models\User) {
        $canEdit = auth()->user()?->can('update', $record) && auth()->id() !== $record->id;
    } else {
        $canEdit = true;
    }
@endphp
@if($definition)
    @access($routeName)
        @if($canEdit)
            <div x-data="recordStatusSwitch(@js(route($routeName, $record->getKey())), @js($active), @js($label))" class="inline-flex flex-col items-start gap-1">
                <button type="button" role="switch" aria-checked="{{ $active ? 'true' : 'false' }}" aria-label="{{ ($active ? 'Deactivate ' : 'Activate ').$label }}" :aria-checked="active.toString()" :aria-label="(active ? 'Deactivate ' : 'Activate ') + label"
                        :disabled="busy" @click="save()" class="inline-flex items-center gap-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 disabled:opacity-60 disabled:cursor-wait">
                    <span class="relative inline-flex h-5 w-9 rounded-full transition-colors" :class="active ? 'bg-green-600' : 'bg-gray-300'">
                        <span class="absolute top-0.5 h-4 w-4 rounded-full bg-white shadow transition-transform" :class="active ? 'translate-x-4' : 'translate-x-0.5'"></span>
                    </span>
                    @unless($hideLabel)
                    <span class="text-xs font-medium" :class="active ? 'text-green-700' : 'text-gray-500'" x-text="active ? 'Active' : 'Inactive'">{{ $active ? 'Active' : 'Inactive' }}</span>
                    @endunless
                </button>
                <span x-cloak x-show="error" x-text="error" role="alert" class="max-w-48 text-xs text-red-600"></span>
            </div>
        @else
            <span class="text-xs font-medium {{ $active ? 'text-green-700' : 'text-gray-500' }}">{{ $active ? 'Active' : 'Inactive' }}</span>
        @endif
    @else
        <span class="text-xs font-medium {{ $active ? 'text-green-700' : 'text-gray-500' }}">{{ $active ? 'Active' : 'Inactive' }}</span>
    @endaccess
@endif
