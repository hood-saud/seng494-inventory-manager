(() => {
    const form = document.getElementById('product-search');
    if (!form) return;
    const results = document.getElementById('product-results');
    const status = document.getElementById('search-status');
    let timer, controller, revision = 0;
    function formUrl() {
        const url = new URL(form.action);
        new FormData(form).forEach((value, key) => { if (value) url.searchParams.set(key, value); });
        return url;
    }
    async function load(url, requestRevision) {
        controller = new AbortController();
        status.textContent = 'Searching…';
        results.setAttribute('aria-busy', 'true');
        try {
            const response = await fetch(url, { headers: {'X-Requested-With': 'XMLHttpRequest'}, signal: controller.signal });
            if (!response.ok || response.redirected) throw new Error('Search unavailable');
            const html = await response.text();
            if (requestRevision !== revision) return;
            // HTML comes from the same authenticated route and uses Blade escaping.
            results.innerHTML = html;
            history.replaceState(null, '', url);
            status.textContent = 'Results updated.';
        } catch (error) {
            if (error.name !== 'AbortError' && requestRevision === revision) {
                status.textContent = 'Live search is unavailable. Use the Search button to reload the page.';
            }
        } finally {
            if (requestRevision === revision) results.removeAttribute('aria-busy');
        }
    }
    form.addEventListener('input', () => {
        clearTimeout(timer); controller?.abort();
        const id = ++revision;
        timer = setTimeout(() => load(formUrl(), id), 300);
    });
    // Normal form submission remains available as a fallback when fetch fails.
    results.addEventListener('click', event => {
        const link = event.target.closest('.pagination a');
        if (!link || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
        event.preventDefault(); clearTimeout(timer); controller?.abort();
        load(new URL(link.href), ++revision);
    });
})();
