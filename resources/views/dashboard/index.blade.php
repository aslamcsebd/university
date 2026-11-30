<x-app-layout>
    <x-slot name="title">Dashboard</x-slot>

    @php
        $groups = $groups ?? [];
    @endphp

    <div class="admin-dashboard">
        <header class="dashboard-masthead">
            <div>
                <h1>Dashboard</h1>
                <p>Welcome back, {{ auth()->user()->name }}.</p>
            </div>
            <time datetime="{{ today()->toDateString() }}">{{ today()->format('l, j F Y') }}</time>
        </header>

        @foreach ($groups as $group => $cards)
            <section class="dashboard-section" aria-labelledby="dashboard-group-{{ \Illuminate\Support\Str::slug($group) }}">
                <h2 id="dashboard-group-{{ \Illuminate\Support\Str::slug($group) }}" class="dashboard-section-heading">{{ $group }}</h2>
                <div class="dashboard-metrics">
                    @foreach ($cards as $card)
                        <x-stat-card :label="$card['label']" :value="number_format($card['value'])"
                                     :tone="$card['tone']" :icon-name="$card['icon']" :href="$card['href'] ?? null" class="dashboard-metric" />
                    @endforeach
                </div>
            </section>
        @endforeach

        @if ($visibleCards['recent-users'] || $visibleCards['system-info'])
            <div class="dashboard-panels">
                @if ($visibleCards['recent-users'])
                    <section class="dashboard-panel" aria-labelledby="dashboard-recent-users">
                        <header class="dashboard-panel-header">
                            <h2 id="dashboard-recent-users">Recent Users</h2>
                            @access('users.index')
                                <a href="{{ route('users.index') }}">View all users <span aria-hidden="true">→</span></a>
                            @endaccess
                        </header>
                        @forelse ($recentUsers as $user)
                            <div class="dashboard-panel-row flex items-center gap-3 px-5 py-3">
                                <x-avatar :name="$user->name" :photo="$user->avatar" class="h-8 w-8" />
                                <div class="min-w-0 flex-1">
                                    <p class="dashboard-panel-value truncate text-sm font-semibold">{{ $user->name }}</p>
                                    <p class="dashboard-panel-label truncate text-xs">{{ $user->email }}</p>
                                </div>
                                <span class="rounded-full px-2 py-0.5 text-xs {{ $user->is_active ? 'bg-green-100 text-green-700 dark:text-emerald-300' : 'bg-slate-100 dashboard-panel-label' }}">
                                    {{ $user->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </div>
                        @empty
                            <p class="dashboard-panel-label px-5 py-8 text-center text-sm">No users yet.</p>
                        @endforelse
                    </section>
                @endif

                @if ($visibleCards['system-info'])
                    <section class="dashboard-panel" aria-labelledby="dashboard-system-info">
                        <header class="dashboard-panel-header">
                            <h2 id="dashboard-system-info">System Info</h2>
                            @access('settings.general')
                                <a href="{{ route('settings.general') }}">Settings <span aria-hidden="true">→</span></a>
                            @endaccess
                        </header>
                        <dl class="px-5 py-2 text-sm">
                            <div class="dashboard-panel-row flex justify-between gap-3 py-2">
                                <dt class="dashboard-panel-label">University</dt>
                                <dd class="dashboard-panel-value text-right font-semibold">{{ $university?->name ?? 'Not configured' }}</dd>
                            </div>
                            <div class="dashboard-panel-row flex justify-between gap-3 py-2">
                                <dt class="dashboard-panel-label">Timezone</dt>
                                <dd class="dashboard-panel-value text-right font-semibold">{{ $university?->timezone ?? 'UTC' }}</dd>
                            </div>
                            <div class="dashboard-panel-row flex justify-between gap-3 py-2">
                                <dt class="dashboard-panel-label">Currency</dt>
                                <dd class="dashboard-panel-value text-right font-semibold">{{ $university?->currency ?? 'USD' }} ({{ $university?->currency_symbol ?? '$' }})</dd>
                            </div>
                            <div class="dashboard-panel-row flex justify-between gap-3 py-2">
                                <dt class="dashboard-panel-label">Laravel</dt>
                                <dd class="dashboard-panel-value text-right font-semibold">{{ app()->version() }}</dd>
                            </div>
                            <div class="dashboard-panel-row flex justify-between gap-3 py-2">
                                <dt class="dashboard-panel-label">PHP</dt>
                                <dd class="dashboard-panel-value text-right font-semibold">{{ PHP_VERSION }}</dd>
                            </div>
                        </dl>
                    </section>
                @endif
            </div>
        @endif
    </div>
</x-app-layout>
