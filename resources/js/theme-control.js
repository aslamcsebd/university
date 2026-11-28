export default function themeControl(saveUrl) {
    return {
        dark: document.documentElement.classList.contains('dark'),
        toggle() {
            this.dark = document.documentElement.classList.toggle('dark');
            const theme = this.dark ? 'dark' : 'light';
            try { localStorage.setItem('theme', theme); } catch {}

            fetch(saveUrl, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                body: new URLSearchParams({ theme }),
            }).catch(() => {});
        },
    };
}
