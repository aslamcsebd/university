import '../css/record-form-dialog.css';
import Alpine from 'alpinejs';
import { setupModalForm } from './modal-form';

export async function openRecordFormDialog(trigger) {
    if (!trigger.isConnected || document.querySelector('.record-form-dialog[open]')) return;

    const load = new AbortController();
    const dialog = document.createElement('dialog');
    dialog.className = 'record-form-dialog';
    dialog.setAttribute('aria-labelledby', 'record-form-dialog-title');
    dialog.innerHTML = `
        <header>
            <h2 id="record-form-dialog-title"></h2>
            <button type="button" aria-label="Close" autofocus>×</button>
        </header>
        <div class="record-form-dialog-body">
            <p role="status">Loading form…</p>
            <div class="record-form-dialog-errors" role="alert" tabindex="-1" hidden></div>
        </div>`;
    dialog.querySelector('h2').textContent = trigger.dataset.recordFormDialog;
    const close = dialog.querySelector('button');
    const body = dialog.querySelector('.record-form-dialog-body');
    const progress = body.querySelector('[role="status"]');
    const errors = body.querySelector('[role="alert"]');
    let saving = false;
    let validation;

    close.addEventListener('click', () => dialog.close());
    dialog.addEventListener('cancel', event => {
        if (saving) event.preventDefault();
    });
    dialog.addEventListener('close', () => {
        load.abort();
        validation?.destroy();
        dialog.remove();
        if (trigger.isConnected) trigger.focus();
    });

    function showErrors(messages) {
        const list = document.createElement('ul');
        for (const message of messages) {
            const item = document.createElement('li');
            item.textContent = message;
            list.append(item);
        }
        errors.replaceChildren(list);
        errors.hidden = false;
        errors.focus();
    }

    document.body.append(dialog);
    dialog.showModal();

    try {
        const response = await fetch(trigger.href, {
            headers: { Accept: 'text/html' },
            cache: 'no-store',
            signal: load.signal,
        });
        if (response.redirected) {
            location.assign(response.url);
            return;
        }
        if (!response.ok) {
            progress.remove();
            showErrors([response.status === 403 ? 'You do not have permission to open this form.' : 'This form could not be opened.']);
            return;
        }

        const page = new DOMParser().parseFromString(await response.text(), 'text/html');
        const form = page.querySelector('form[data-record-form]');
        const actions = form?.querySelector(':scope > [data-record-form-actions]');
        if (!actions || new URL(form.getAttribute('action'), response.url).origin !== location.origin) {
            location.assign(trigger.href);
            return;
        }
        form.action = new URL(form.getAttribute('action'), response.url);
        if (form.dataset.recordFormSize) dialog.dataset.size = form.dataset.recordFormSize;
        progress.remove();
        const fields = document.createElement('div');
        fields.className = 'record-form-dialog-fields';
        fields.append(errors, ...Array.from(form.childNodes).filter(node => node !== actions));
        form.append(fields, actions);

        let cancel = actions.querySelector('[data-record-form-cancel]');
        if (!cancel) {
            cancel = document.createElement('button');
            cancel.type = 'button';
            cancel.dataset.recordFormCancel = '';
            cancel.textContent = 'Cancel';
            actions.prepend(cancel);
        }
        cancel.addEventListener('click', event => {
            event.preventDefault();
            if (!saving) dialog.close();
        });
        body.append(form);
        Alpine.initTree(form);
        validation = setupModalForm(form);

        form.addEventListener('submit', async event => {
            if (event.defaultPrevented) return;
            event.preventDefault();
            if (saving) return;

            const data = new FormData(form, event.submitter);
            const submit = event.submitter;
            saving = true;
            close.disabled = true;
            if (submit) submit.disabled = true;
            form.setAttribute('aria-busy', 'true');
            errors.hidden = true;
            let refresh = false;
            try {
                const saved = await fetch(form.action, {
                    method: form.method,
                    body: data,
                    headers: { Accept: 'application/json' },
                    redirect: 'manual',
                });
                if (saved.type === 'opaqueredirect' || saved.ok) {
                    refresh = true;
                    location.reload();
                    return;
                }
                if (saved.status === 422) {
                    const validation = await saved.json();
                    const messages = Object.values(validation.errors ?? {}).flat();
                    showErrors(messages.length ? messages : [validation.message ?? 'Check the form and try again.']);
                } else if (saved.status === 401 || saved.status === 419) {
                    showErrors(['Your session expired. Reload the page and sign in again before saving.']);
                } else if (saved.status === 403) {
                    showErrors(['You no longer have permission to save this form.']);
                } else {
                    showErrors(['The server could not confirm the save. Check the list before submitting again.']);
                }
            } catch {
                showErrors(['The connection was interrupted. Check the list before submitting again.']);
            } finally {
                if (!refresh) {
                    saving = false;
                    close.disabled = false;
                    form.removeAttribute('aria-busy');
                validation.refresh();
                }
            }
        });
    } catch (error) {
        if (error.name !== 'AbortError') {
            progress.remove();
            showErrors(['The form could not be loaded. Close the dialog and try again.']);
        }
    }
}
