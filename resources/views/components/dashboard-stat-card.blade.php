@props(['value' => 0, 'label', 'tone' => 'blue'])

<x-stat-card :value="$value" :label="$label" :tone="$tone" {{ $attributes }}>
    <x-slot name="icon">{{ $icon }}</x-slot>
</x-stat-card>
