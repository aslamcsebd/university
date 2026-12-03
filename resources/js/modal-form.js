import '../css/modal-form.css';

let nextErrorId = 0;

function fieldMessage(field) {
    if (field.hasAttribute('data-modal-selection')) {
        const value = field.closest('[data-modal-picker]').querySelector('input[type="hidden"]').value;
        return value ? '' : 'Select an option from the list.';
    }

    if (field.required && !field.value.trim()) {
        return 'This field is required.';
    }
    if (field.value && field.minLength > 0 && field.value.length < field.minLength) {
        return `Enter at least ${field.minLength} characters.`;
    }
    if (field.value && field.maxLength > 0 && field.value.length > field.maxLength) {
        return `Enter no more than ${field.maxLength} characters.`;
    }
    const relatedName = field.dataset.modalAfter || field.dataset.modalAtOrAfter;
    const related = relatedName && field.form.elements.namedItem(relatedName);
    if (field.value && related?.value) {
        if (field.dataset.modalAfter && field.value <= related.value) return 'Enter a value after the start.';
        if (field.dataset.modalAtOrAfter && field.value < related.value) return 'Enter a value at or after the start.';
    }
    if (field.dataset.modalRequiredGroup && !field.form.querySelector(`input[name="${field.name}"]:checked`)) {
        return 'Select at least one option.';
    }
    return field.validationMessage;
}

export function setupModalForm(form, active = () => true) {
    const lifetime = new AbortController();
    const errors = new Map();
    const checks = new Map();
    let frame;
    let opened = false;

    function fields() {
        return Array.from(form.elements).filter(field =>
            field.matches('input:not([type="hidden"], [type="button"], [type="submit"]), select, textarea')
            && !field.matches(':disabled') && field.getClientRects().length,
        );
    }

    function message(field, text) {
        let error = errors.get(field);
        if (!text) {
            if (!error) return;
            const descriptions = (field.getAttribute('aria-describedby') ?? '').split(/\s+/).filter(id => id && id !== error.id);
            if (descriptions.length) field.setAttribute('aria-describedby', descriptions.join(' '));
            else field.removeAttribute('aria-describedby');
            field.removeAttribute('data-modal-invalid');
            field.removeAttribute('aria-invalid');
            error.remove();
            errors.delete(field);
            return;
        }
        if (!error) {
            error = document.createElement('span');
            error.className = 'modal-field-error';
            error.id = `modal-field-error-${++nextErrorId}`;
            error.setAttribute('aria-live', 'polite');
            errors.set(field, error);
            field.after(error);
            field.setAttribute('aria-describedby', [field.getAttribute('aria-describedby'), error.id].filter(Boolean).join(' '));
            field.setAttribute('data-modal-invalid', '');
            field.setAttribute('aria-invalid', 'true');
        }
        if (error.textContent !== text) error.textContent = text;
    }

    function update() {
        if (!opened) return;
        const blocked = form.getAttribute('aria-busy') === 'true' || fields().some(field =>
            fieldMessage(field) || checks.get(field)?.pending || checks.get(field)?.error,
        );
        for (const submit of form.querySelectorAll('button[type="submit"], input[type="submit"]')) {
            submit.disabled = blocked;
        }
    }

    function clearCheck(field) {
        const check = checks.get(field);
        if (!check) return;
        clearTimeout(check.timer);
        check.controller?.abort();
        checks.delete(field);
    }

    function checkUnique(field) {
        const value = field.value.trim();
        const url = form.dataset.modalUnique;
        if (!url || !field.hasAttribute('data-modal-unique-field') || !value || fieldMessage(field)) return;
        const record = form.dataset.modalRecord;
        const parent = form.dataset.modalParent;
        const check = { pending: true };
        checks.set(field, check);
        check.timer = setTimeout(async () => {
            check.controller = new AbortController();
            try {
                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        Accept: 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': form.elements.namedItem('_token').value,
                    },
                    body: JSON.stringify({
                        field: field.name,
                        value,
                        record: record || undefined,
                        parent: parent || undefined,
                    }),
                    signal: check.controller.signal,
                });
                if (response.ok && (await response.json()).duplicate) {
                    check.error = 'This value already exists.';
                }
            } catch {
                // The save request still runs the server validation.
            } finally {
                if (opened && checks.get(field) === check && value === field.value.trim()
                    && record === form.dataset.modalRecord && parent === form.dataset.modalParent) {
                    check.pending = false;
                    message(field, check.error);
                    update();
                }
            }
        }, 300);
    }

    function onChange(event) {
        if (!opened) return;
        const field = event.target.matches('input, select, textarea') ? event.target : null;
        if (field && fields().includes(field)) {
            const value = field.value.trim();
            const issue = fieldMessage(field);
            if (event.type === 'input' || !checks.has(field)) {
                clearCheck(field);
                checkUnique(field);
            }
            message(field, value ? issue || checks.get(field)?.error : '');
            for (const error of form.querySelectorAll('[data-modal-server-error]')) {
                if (error.dataset.modalServerError === field.name) error.hidden = true;
            }
        }
        // Alpine updates selected IDs, visibility and required bindings after the input event.
        queueMicrotask(() => {
            for (const invalid of errors.keys()) {
                if (invalid !== field) message(invalid, fieldMessage(invalid) || checks.get(invalid)?.error);
            }
            update();
        });
    }

    const options = { signal: lifetime.signal };
    form.addEventListener('input', onChange, options);
    form.addEventListener('change', onChange, options);
    form.addEventListener('modal-field-change', onChange, options);
    form.addEventListener('blur', event => {
        const field = event.target;
        if (opened && fields().includes(field)) {
            message(field, fieldMessage(field) || checks.get(field)?.error);
            update();
        }
    }, { ...options, capture: true });
    form.addEventListener('invalid', event => {
        if (!opened || !fields().includes(event.target)) return;
        event.preventDefault();
        message(event.target, fieldMessage(event.target));
        update();
    }, { ...options, capture: true });
    form.addEventListener('submit', event => {
        if (!opened) return;
        for (const field of fields()) {
            const issue = fieldMessage(field) || checks.get(field)?.error;
            if (issue) message(field, issue);
            if (issue || checks.get(field)?.pending) event.preventDefault();
        }
        update();
    }, { ...options, capture: true });

    form.setAttribute('autocomplete', 'off');
    const panel = form.closest('[data-modal-panel]');
    const observer = new MutationObserver(refresh);
    observer.observe(form, { attributeFilter: ['aria-busy'] });
    if (panel) observer.observe(panel, { attributeFilter: ['class'] });

    function refresh() {
        cancelAnimationFrame(frame);
        if (!active() || panel?.classList.contains('hidden')) {
            if (!opened) return;
            opened = false;
            for (const field of checks.keys()) clearCheck(field);
            for (const field of errors.keys()) message(field, '');
            for (const error of form.querySelectorAll('[data-modal-server-error]')) error.hidden = true;
            if (form.hasAttribute('data-modal-reset')) {
                form.reset();
                for (const field of form.querySelectorAll('[data-modal-default]')) {
                    if (field.type === 'checkbox') field.checked = field.dataset.modalDefault === 'true';
                    else field.value = field.dataset.modalDefault;
                    field.dispatchEvent(new Event('change', { bubbles: true }));
                }
            }
            return;
        }
        frame = requestAnimationFrame(() => {
            opened = true;
            update();
        });
    }

    refresh();

    return {
        refresh,
        destroy() {
            observer.disconnect();
            lifetime.abort();
            cancelAnimationFrame(frame);
            for (const field of checks.keys()) clearCheck(field);
        },
    };
}

export default function installModalForms(Alpine) {
    Alpine.directive('modal-form', (form, { expression }, { evaluateLater, effect, cleanup }) => {
        const evaluate = evaluateLater(expression || 'true');
        let active;
        const validation = setupModalForm(form, () => active);
        effect(() => evaluate(value => {
            active = value;
            validation.refresh();
        }));
        cleanup(() => validation.destroy());
    });
}
