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
        dropdownStyle: {},
        init() {
            const chosen = this.options.find((option) => String(option.id) === String(selected));
            if (chosen) {
                this.selectedId = chosen.id;
                this.query = this.labelFor(chosen);
            }
            this.syncHidden();
            this.$nextTick(() => {
                window.addEventListener('scroll', this.reposition, true);
                window.addEventListener('resize', this.reposition);
            });
        },
        syncHidden() {
            const hidden = this.$el.querySelector('input[type="hidden"]');
            if (hidden) hidden.value = this.selectedId ?? '';
        },
        destroy() {
            window.removeEventListener('scroll', this.reposition, true);
            window.removeEventListener('resize', this.reposition);
        },
        reposition() {
            if (!this.open) return;
            const trigger = this.$refs.input;
            if (!trigger) return;
            const rect = trigger.getBoundingClientRect();
            const gap = 4;
            const minH = 160;
            const maxH = 288;
            const spaceBelow = window.innerHeight - rect.bottom - gap - 8;
            const spaceAbove = rect.top - gap - 8;
            const openUp = spaceBelow < minH && spaceAbove > spaceBelow;
            const available = openUp ? spaceAbove : spaceBelow;
            const height = Math.max(minH, Math.min(maxH, available));
            let left = rect.left;
            const width = rect.width;
            if (left + width > window.innerWidth - 8) left = Math.max(8, window.innerWidth - width - 8);
            const style = {
                position: 'fixed',
                left: `${left}px`,
                width: `${width}px`,
                maxHeight: `${height}px`,
                overflowY: 'auto',
            };
            if (openUp) {
                style.bottom = `${window.innerHeight - rect.top + gap}px`;
            } else {
                style.top = `${rect.bottom + gap}px`;
            }
            this.dropdownStyle = style;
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
            this.syncHidden();
        },
        onFocus() {
            this.open = true;
            this.visibleCount = 10;
            this.$nextTick(() => this.reposition());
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
            this.syncHidden();
            this.$nextTick(() => this.reposition());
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
            if (!searchUrl) {
                this.message = '';
                return;
            }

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
