document.addEventListener('submit', async (event) => {
    const form = event.target;
    if (!(form instanceof HTMLFormElement) || !new URL(form.action).pathname.startsWith('/api/admin/')) return;

    event.preventDefault();
    const data = new FormData(form);
    const method = (data.get('_method') || form.method).toString().toUpperCase();
    const response = await fetch(form.action, {
        method: method === 'GET' ? 'GET' : 'POST',
        headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        body: data,
        credentials: 'same-origin',
    });

    if (response.ok) {
        window.location.href = form.action.includes('/login') ? '/admin' :
            form.action.includes('/logout') ? '/admin/login' :
            form.action.includes('/products/') || form.action.endsWith('/products') ? '/admin/products' :
            form.action.includes('/categories/') ? '/admin/categories' : window.location.href;
        return;
    }

    const error = await response.json().catch(() => ({}));
    const message = Object.values(error.errors || {}).flat().join('\n') || error.message || 'Request failed.';
    alert(message);
});

document.addEventListener('click', (event) => {
    const link = event.target.closest('a[href]');
    if (!link) return;
    const url = new URL(link.href);
    if (url.origin !== window.location.origin || !url.pathname.startsWith('/api/admin/')) return;
    event.preventDefault();
    url.pathname = url.pathname.replace(/^\/api/, '');
    window.location.href = url.href;
});
