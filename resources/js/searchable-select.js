export default function searchableSelect(searchUrl, initialOptions = [], selected = null) {
    let pending;
    let timer;

    const normalize = (options) => (options || [])
        .map((option) => ({
            id: option.id,
            label: option.label ?? option.name ?? '',
            code: option.code ?? '',
        }))
        .sort((a, b) => a.label.localeCompare(b.label, undefined, { sensitivity: 'base' }));

    return {
        query: '',
        open: false,
        message: '',
        visibleCount: 10,
        selectedId: selected ?? null,
        options: normalize(initialOptions),
        matches: normalize(initialOptions),
        init() {
            const chosen = this.options.find((option) => String(option.id) === String(selected));
            if (chosen) {
                this.selectedId = chosen.id;
                this.query = this.labelFor(chosen);
            }
        },
        labelFor(option) {
            return option.code ? `${option.label} (${option.code})` : option.label;
        },
        placeholder() {
            return this.selectedId ? this.query : 'Search by name or ID';
        },
        loadMore() {
            this.visibleCount += 10;
        },
        choose(option) {
            this.selectedId = option.id;
            this.query = this.labelFor(option);
            this.open = false;
            this.message = '';
        },
        onFocus() {
            this.open = true;
            this.visibleCount = 10;
            if (this.selectedId) {
                this.matches = this.options;
            } else {
                this.filter();
            }
        },
        onInput() {
            this.selectedId = null;
            this.open = true;
            this.visibleCount = 10;
            clearTimeout(timer);
            timer = setTimeout(() => this.filter(), 200);
        },
        async filter() {
            const query = this.query.trim();
            pending?.abort();
            this.visibleCount = 10;
            if (!query) {
                this.matches = this.options;
                this.message = '';
                return;
            }

            const local = this.options.filter((option) =>
                `${option.label} ${option.code}`.toLowerCase().includes(query.toLowerCase()),
            );
            this.matches = local;

            pending = new AbortController();
            const { signal } = pending;
            this.message = 'Searching…';
            const url = new URL(searchUrl, window.location.href);
            url.searchParams.set('q', query);
            try {
                const response = await fetch(url, { headers: { Accept: 'application/json' }, signal });
                if (!response.ok) throw new Error('Search failed');
                const records = await response.json();
                if (signal.aborted || this.query.trim() !== query) return;
                this.matches = normalize(records);
                this.message = records.length ? `${records.length} matching ${records.length === 1 ? 'record' : 'records'}`
                    : 'No matching records';
            } catch (error) {
                if (!signal.aborted && this.query.trim() === query) {
                    this.matches = local;
                    this.message = local.length ? '' : 'Search unavailable. Try again.';
                }
            }
        },
    };
}