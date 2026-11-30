(() => {
    const chat = document.querySelector('[data-support-chat]');
    const inbox = document.querySelector('[data-support-inbox]');
    const error = document.querySelector('[data-support-error], [data-support-inbox-error]');
    const headers = { Accept: 'application/json' };
    let cursor = 0;
    let inboxSnapshot;
    let loading = false;

    async function refresh() {
        if (loading || document.hidden) return;
        loading = true;
        try {
            if (inbox) {
                const response = await fetch(inbox.dataset.supportInbox, { headers });
                if (!response.ok) throw new Error(response.status);
                const customers = await response.json();
                const snapshot = JSON.stringify(customers);
                if (inboxSnapshot !== snapshot) {
                    inboxSnapshot = snapshot;
                    inbox.querySelector('[data-support-customers]').replaceChildren(...customers.map(customer => {
                        const item = document.createElement('li');
                        const link = document.createElement('a');
                        link.href = inbox.dataset.supportInbox + '/' + customer.id;
                        link.setAttribute('translate', 'no');
                        const initials = document.createElement('span');
                        initials.className = 'support-emblem';
                        initials.setAttribute('aria-hidden', 'true');
                        initials.textContent = customer.name.trim().split(/\s+/).slice(0, 2).map(part => Array.from(part)[0]).join('').toUpperCase();
                        const name = document.createElement('span');
                        name.textContent = customer.name;
                        link.append(initials, name);
                        if (chat && link.href === chat.dataset.supportChat) link.setAttribute('aria-current', 'page');
                        item.append(link);
                        return item;
                    }));
                    inbox.querySelector('[data-support-empty]').hidden = customers.length > 0;
                }
            }

            if (chat) {
                const log = chat.querySelector('[data-support-log]');
                const url = new URL(chat.dataset.supportChat);
                url.searchParams.set('after', cursor);
                const response = await fetch(url, { headers });
                if (!response.ok) throw new Error(response.status);
                const messages = await response.json();
                const atBottom = log.scrollHeight - log.scrollTop - log.clientHeight < 40;
                if (messages.length) chat.querySelector('[data-support-start]').hidden = true;
                for (const message of messages) {
                    const bubble = document.createElement('p');
                    bubble.className = 'support-bubble';
                    bubble.classList.toggle('is-own', Boolean(Number(message.from_admin)) === (chat.dataset.supportAdmin === 'yes'));
                    bubble.setAttribute('translate', 'no');
                    bubble.dir = 'auto';
                    bubble.textContent = message.body;
                    log.append(bubble);
                    cursor = message.id;
                }
                if (atBottom) log.scrollTop = log.scrollHeight;
            }
            error.hidden = true;
        } catch {
            error.hidden = false;
        } finally {
            loading = false;
        }
    }

    if (chat) {
        const form = chat.querySelector('form');
        const body = form.elements.body;
        const button = form.querySelector('button');
        form.addEventListener('submit', async event => {
            event.preventDefault();
            if (button.disabled || !body.value.trim()) return;
            const data = new FormData(form);
            body.readOnly = true;
            button.disabled = true;
            try {
                const response = await fetch(form.action, { method: 'POST', headers, body: data });
                if (!response.ok) throw new Error(response.status);
                body.value = '';
                await refresh();
            } catch {
                error.hidden = false;
            } finally {
                body.readOnly = false;
                button.disabled = false;
                body.focus();
            }
        });
    }

    refresh();
    setInterval(refresh, 2500);
    document.addEventListener('visibilitychange', refresh);
})();
