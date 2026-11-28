@props(['value' => 0, 'label', 'tone' => null, 'accent' => null, 'symbol' => null, 'iconName' => null, 'subtext' => null, 'href' => null, 'compact' => false])

@php
    $colors = [
        'blue' => 'bg-blue-100 text-blue-600', 'green' => 'bg-green-100 text-green-600',
        'purple' => 'bg-purple-100 text-purple-600', 'yellow' => 'bg-yellow-100 text-yellow-600',
        'red' => 'bg-red-100 text-red-600', 'orange' => 'bg-orange-100 text-orange-600',
        'indigo' => 'bg-indigo-100 text-indigo-600', 'teal' => 'bg-teal-100 text-teal-600',
        'cyan' => 'bg-cyan-100 text-cyan-600', 'pink' => 'bg-pink-100 text-pink-600',
        'gray' => 'bg-gray-100 text-gray-600', 'amber' => 'bg-amber-100 text-amber-600',
        'violet' => 'bg-violet-100 text-violet-600', 'sky' => 'bg-sky-100 text-sky-600',
        'emerald' => 'bg-emerald-100 text-emerald-600',
    ];
    $hexTones = [
        '#6366f1' => 'indigo', '#4f46e5' => 'indigo', '#4338ca' => 'indigo',
        '#0ea5e9' => 'sky', '#38bdf8' => 'sky', '#10b981' => 'green', '#059669' => 'green',
        '#f59e0b' => 'amber', '#fbbf24' => 'amber', '#8b5cf6' => 'purple', '#7c3aed' => 'purple',
        '#ec4899' => 'pink', '#14b8a6' => 'teal', '#f43f5e' => 'red', '#ef4444' => 'red',
        '#dc2626' => 'red', '#94a3b8' => 'gray', '#64748b' => 'gray', '#2563eb' => 'blue',
    ];
    $caption = mb_strtolower((string) $label);
    if (!$tone && $accent !== 'text-gray-900' && preg_match('/(?:bg|text)-(blue|green|purple|yellow|red|orange|indigo|teal|cyan|pink|gray|amber|violet|sky|emerald)-/', (string) $accent, $match)) {
        $tone = $match[1];
    }
    if (!$tone && preg_match('/#[a-f0-9]{6}/i', (string) $accent, $match)) {
        $tone = $hexTones[strtolower($match[0])] ?? null;
    }
    if (!$tone) {
        $tone = str_contains($caption, 'inactive') || str_contains($caption, 'reject') || str_contains($caption, 'fail') || str_contains($caption, 'absent') || str_contains($caption, 'overdue') || str_contains($caption, 'expense') || str_contains($caption, 'cancel') ? 'red'
            : (str_contains($caption, 'pending') || str_contains($caption, 'due') || str_contains($caption, 'leave') || str_contains($caption, 'upcoming') ? 'amber'
            : (str_contains($caption, 'active') || str_contains($caption, 'paid') || str_contains($caption, 'approved') || str_contains($caption, 'passed') || str_contains($caption, 'present') || str_contains($caption, 'income') || str_contains($caption, 'available') ? 'green' : 'blue'));
    }
    $symbols = [
        '👥' => 'users', '🧑🎓' => 'users', '👨🎓' => 'users', '👤' => 'user-group',
        '👨🏫' => 'user-group', '🎓' => 'academic-cap', '🏛' => 'academic-cap', '🏫' => 'office-building',
        '🏢' => 'office-building', '📖' => 'book-open', '📚' => 'book-open', '📋' => 'clipboard-list',
        '📝' => 'pencil-alt', '📄' => 'document-text', '📊' => 'chart-bar', '📈' => 'trending-up',
        '📅' => 'calendar', '🗓' => 'calendar', '⏱' => 'clock', '⏰' => 'clock',
        '💰' => 'currency-dollar', '💸' => 'currency-dollar', '💳' => 'cash', '🧾' => 'receipt-tax',
        '✅' => 'check-circle', '❌' => 'exclamation', '⚠' => 'exclamation', '🔒' => 'shield-check',
        '📁' => 'collection', '🗂' => 'collection', '⭐' => 'star', '🎯' => 'badge-check',
        '🏖' => 'calendar', '🔴' => 'bell', '📢' => 'speakerphone', '🚌' => 'truck',
        '⏳' => 'clock', '📤' => 'document-add', '🔬' => 'clipboard-check', '🆕' => 'plus-circle',
    ];
    $normalizedSymbol = preg_replace('/[\x{FE0F}\x{200D}]/u', '', (string) $symbol);
    $resolvedIcon = $iconName ?? $symbols[$normalizedSymbol] ?? null;
    $statusIcons = [
        'active' => 'check-circle', 'approved' => 'check-circle', 'passed' => 'check-circle', 'present' => 'check-circle',
        'completed' => 'check-circle', 'available' => 'check-circle', 'inactive' => 'exclamation', 'rejected' => 'exclamation',
        'failed' => 'exclamation', 'absent' => 'exclamation', 'cancelled' => 'exclamation', 'pending' => 'clock', 'upcoming' => 'clock',
    ];
    $resolvedIcon ??= $statusIcons[$caption] ?? null;
    if (!$resolvedIcon) {
        $resolvedIcon = str_contains($caption, 'student') || str_contains($caption, 'staff') || str_contains($caption, 'member') ? 'users'
            : (str_contains($caption, 'fee') || str_contains($caption, 'paid') || str_contains($caption, 'balance') || str_contains($caption, 'income') || str_contains($caption, 'expense') || str_contains($caption, 'payroll') ? 'currency-dollar'
            : (str_contains($caption, 'book') || str_contains($caption, 'subject') || str_contains($caption, 'course') ? 'book-open'
            : (str_contains($caption, 'session') || str_contains($caption, 'semester') || str_contains($caption, 'leave') || str_contains($caption, 'month') ? 'calendar'
            : (str_contains($caption, 'room') || str_contains($caption, 'building') || str_contains($caption, 'department') || str_contains($caption, 'campus') ? 'office-building' : 'chart-bar'))));
    }
    $tag = $href ? 'a' : 'div';
    $classes = 'bg-white rounded-xl border border-gray-200 flex items-stretch justify-between '.($compact ? 'p-3 gap-3' : 'p-5 gap-4');
    if ($href) $classes .= ' hover:shadow-sm transition-shadow focus:outline-none focus:ring-2 focus:ring-blue-500';
@endphp

<{{ $tag }} {{ $attributes->merge(['class' => $classes]) }} @if($href) href="{{ $href }}" @endif data-stat-card>
    <div class="min-w-0">
        <p data-stat-value class="font-bold text-gray-900 break-words {{ $compact ? 'text-xl leading-6' : 'text-2xl leading-7' }}">{{ $value }}</p>
        <p data-stat-label class="mt-1 text-gray-500 {{ $compact ? 'text-xs leading-4' : 'text-sm leading-5' }}">{{ $label }}</p>
        @if($subtext !== null && $subtext !== '')
            <p class="mt-1 text-xs leading-4 text-gray-400">{{ $subtext }}</p>
        @endif
    </div>
    <div data-stat-icon class="shrink-0 rounded-xl flex items-center justify-center {{ $compact ? 'w-10' : 'w-[52px]' }} {{ $colors[$tone] ?? $colors['blue'] }}" aria-hidden="true">
        @if(isset($icon))
            {{ $icon }}
        @else
            <x-sidebar-icon :name="$resolvedIcon" class="{{ $compact ? 'w-6 h-6' : 'w-8 h-8' }}" />
        @endif
    </div>
</{{ $tag }}>
