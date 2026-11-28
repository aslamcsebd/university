const selectors = {
    sidebar: '#application-sidebar',
    topbar: '[data-sidebar-topbar]',
    content: '[data-sidebar-content]',
    extras: '[data-sidebar-extras]',
};

function pageParts(document) {
    const parts = Object.fromEntries(Object.entries(selectors).map(([key, selector]) => [key, document.querySelector(selector)]));
    return Object.values(parts).every(Boolean) ? parts : null;
}

function pageStyles(document) {
    const start = document.head.querySelector('meta[name="sidebar-styles-start"]');
    const end = document.head.querySelector('meta[name="sidebar-styles-end"]');
    if (!start || !end) return null;

    const styles = [];
    for (let node = start.nextElementSibling; node; node = node.nextElementSibling) {
        if (node === end) return { styles, end };
        if (node.tagName !== 'STYLE') return null;
        styles.push(node);
    }
    return null;
}

function hasScripts(parts) {
    return [parts.content, parts.extras].some(part =>
        Array.from(part.querySelectorAll('script')).some(script => script.type !== 'application/json'));
}

export default function installSidebarNavigation(Alpine, preparePage) {
    const layout = document.body.dataset.sidebarPage;
    if (!layout || !pageParts(document) || !pageStyles(document)) return;

    let displayedUrl = location.href;
    let pending;
    let displayedEntry = history.state?.sidebarEntry ?? 0;
    let nextEntry = displayedEntry;
    const scrollPositions = new Map();
    history.replaceState({ ...history.state, sidebarEntry: displayedEntry }, '');
    history.scrollRestoration = 'manual';

    async function navigate(url, fromHistory = false) {
        pending?.abort();
        const controller = new AbortController();
        pending = controller;
        const { signal } = controller;
        const current = pageParts(document);
        const requestedUrl = url.href;
        let fallback = requestedUrl;
        let committed = false;

        if (!current) {
            location.assign(fallback);
            return;
        }
        if (!fromHistory && displayedUrl === requestedUrl && location.href === requestedUrl) {
            pending = null;
            current.content.removeAttribute('aria-busy');
            delete document.body.dataset.sidebarLoading;
            return;
        }

        scrollPositions.set(displayedEntry, current.content.scrollTop);
        const entry = fromHistory ? history.state?.sidebarEntry ?? ++nextEntry : ++nextEntry;
        current.content.setAttribute('aria-busy', 'true');
        document.body.dataset.sidebarLoading = '';

        try {
            const response = await fetch(url, { headers: { Accept: 'text/html' }, cache: 'no-store', signal });
            const destination = new URL(response.url || requestedUrl);
            if (destination.origin !== location.origin) throw new Error('Navigation left this site');
            fallback = destination.href;
            if (!response.ok || !response.headers.get('Content-Type')?.includes('text/html')) {
                throw new Error('Navigation needs a full page');
            }

            const nextDocument = new DOMParser().parseFromString(await response.text(), 'text/html');
            const incoming = pageParts(nextDocument);
            const incomingStyles = pageStyles(nextDocument);
            const currentStyles = pageStyles(document);
            if (nextDocument.body.dataset.sidebarPage !== layout || !incoming || !incomingStyles || !currentStyles || hasScripts(incoming)) {
                throw new Error('Page layout requires a full page');
            }
            await preparePage(incoming.content);
            if (signal.aborted) return;

            const replaced = Object.fromEntries(Object.entries(incoming).map(([key, element]) => [key, document.importNode(element, true)]));
            const oldNav = current.sidebar.querySelector('nav');
            const sidebarScroll = oldNav?.scrollTop ?? 0;
            const openGroups = new Map(Array.from(current.sidebar.querySelectorAll('[data-sidebar-group]'),
                group => [group.dataset.sidebarGroup, Alpine.$data(group).open]));
            replaced.sidebar.querySelectorAll('[data-sidebar-group]').forEach(group => {
                group.dataset.sidebarOpen = String(group.dataset.sidebarActive === 'true' || openGroups.get(group.dataset.sidebarGroup) === true);
            });

            const nextToken = nextDocument.querySelector('meta[name="csrf-token"]')?.content;
            const currentToken = document.querySelector('meta[name="csrf-token"]');
            if (nextToken && currentToken) currentToken.content = nextToken;
            document.title = nextDocument.title;
            if (fromHistory) history.replaceState({ ...history.state, sidebarEntry: entry }, '', destination);
            else history.pushState({ sidebarEntry: entry }, '', destination);
            committed = true;
            nextEntry = Math.max(nextEntry, entry);
            displayedEntry = entry;
            displayedUrl = destination.href;

            Alpine.mutateDom(() => {
                currentStyles.styles.forEach(style => style.remove());
                currentStyles.end.before(...incomingStyles.styles.map(style => document.importNode(style, true)));
                for (const [key, element] of Object.entries(replaced)) {
                    Alpine.destroyTree(current[key]);
                    current[key].replaceWith(element);
                    Alpine.initTree(element);
                }
            });

            const nav = replaced.sidebar.querySelector('nav');
            if (nav) nav.scrollTop = sidebarScroll;
            replaced.content.focus({ preventScroll: true });
            replaced.content.scrollTop = fromHistory ? scrollPositions.get(entry) ?? 0 : 0;
        } catch (error) {
            if (!signal.aborted) {
                if (fromHistory || committed) location.replace(fallback);
                else location.assign(fallback);
            }
        } finally {
            if (pending === controller) {
                pending = null;
                current.content.removeAttribute('aria-busy');
                delete document.body.dataset.sidebarLoading;
            }
        }
    }

    document.addEventListener('click', event => {
        if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
        const link = event.target.closest?.('#application-sidebar a[href]');
        if (!link || (link.target && link.target !== '_self') || link.hasAttribute('download')) return;
        const destination = new URL(link.href);
        if (destination.origin !== location.origin || destination.hash) return;

        event.preventDefault();
        navigate(destination);
    });
    window.addEventListener('popstate', () => {
        const destination = new URL(location.href);
        const displayed = new URL(displayedUrl);
        if (destination.pathname === displayed.pathname && destination.search === displayed.search) {
            pending?.abort();
            displayedUrl = destination.href;
            return;
        }
        navigate(destination, true);
    });
}
