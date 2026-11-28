export default function searchableSelect(searchUrl) {
    let initialOptions;
    let pending;

    return {
        query: '',
        message: '',
        init() {
            this.$nextTick(() => { initialOptions = Array.from(this.$refs.select.options).slice(1); });
        },
        async filter() {
            const query = this.query.trim();
            pending?.abort();
            if (!query) {
                this.replaceOptions(initialOptions, false);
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
                const options = records.map(record => new Option(`${record.label} (${record.code})`, record.id));
                const exact = records.find(record => record.code?.toLowerCase() === query.toLowerCase());
                this.replaceOptions(options, true, exact?.id);
                this.message = options.length === 30 ? 'Showing 30 matches. Refine your search.'
                    : options.length ? `${options.length} matching ${options.length === 1 ? 'record' : 'records'}` : 'No matching records';
            } catch (error) {
                if (!signal.aborted && this.query.trim() === query) this.message = 'Search unavailable. Try again.';
            }
        },
        replaceOptions(options, expand, preferredValue) {
            const select = this.$refs.select;
            const selected = select.selectedOptions[0];
            const matches = [...(options ?? [])];
            if (!expand && selected?.value && !matches.some(option => option.value === selected.value)) {
                matches.unshift(selected);
            }
            select.replaceChildren(this.$refs.placeholder, ...matches);
            select.value = preferredValue || (matches.some(option => option.value === selected?.value) ? selected.value : '');
            select.size = expand ? Math.max(2, Math.min(matches.length + 1, 6)) : 1;
        },
    };
}
