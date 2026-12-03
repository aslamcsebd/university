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
            <div class="dashboard-masthead-meta">
                <div class="dashboard-clock" x-data="{
                        now: '',
                        init() {
                            this.tick();
                            setInterval(() => this.tick(), 1000);
                        },
                        tick() {
                            this.now = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false });
                        }
                    }" x-text="now"></div>
                <time datetime="{{ today()->toDateString() }}">{{ today()->format('l, j F Y') }}</time>
            </div>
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
    </div>
</x-app-layout>
