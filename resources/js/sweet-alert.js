const titles = { success: 'Success', error: 'Something went wrong', warning: 'Please check', info: 'Information' };

// All callers share one queue so a notification never replaces an open confirmation.
export function createSweetAlert(swal) {
    let queue = Promise.resolve();
    let activeToast = false;
    let waitingDialogs = 0;
    const show = (options = {}) => {
        const { title, text = '', icon = 'info', ...settings } = options;
        const isToast = settings.toast === true;
        if (!isToast) {
            waitingDialogs++;
            if (activeToast) swal.close();
        }
        const run = async () => {
            // A pending action takes priority over queued background notifications.
            if (isToast && waitingDialogs) return { isDismissed: true };
            activeToast = isToast;
            try {
                return await swal.fire({
                    buttonsStyling: false,
                    heightAuto: false,
                    confirmButtonText: 'OK',
                    showClass: { popup: 'ums-alert-enter', backdrop: 'ums-alert-backdrop-enter', icon: '' },
                    hideClass: { popup: 'ums-alert-leave', backdrop: 'ums-alert-backdrop-leave', icon: '' },
                    customClass: {
                        container: isToast ? 'ums-alert-container ums-toast-container' : 'ums-alert-container',
                        popup: isToast ? `ums-alert-popup ums-alert-toast ums-toast-${icon}` : 'ums-alert-popup',
                        title: 'ums-alert-title',
                        htmlContainer: 'ums-alert-text',
                        actions: 'ums-alert-actions',
                        confirmButton: 'ums-alert-confirm',
                        cancelButton: 'ums-alert-cancel',
                        closeButton: 'ums-alert-close',
                    },
                    ...settings,
                    icon,
                    titleText: String(title ?? titles[icon] ?? titles.info),
                    text: String(text),
                    html: undefined,
                });
            } finally {
                activeToast = false;
                if (!isToast) waitingDialogs--;
            }
        };
        const result = queue.then(run, run);
        queue = result.catch(() => {});
        return result;
    };

    const toast = (text, icon = 'success') => show({
        icon,
        title: text,
        toast: true,
        position: 'bottom-end',
        showConfirmButton: false,
        showCloseButton: true,
        timer: 3500,
        timerProgressBar: true,
        didOpen: (popup) => {
            popup.addEventListener('mouseenter', () => swal.stopTimer());
            popup.addEventListener('mouseleave', () => swal.resumeTimer());
            popup.addEventListener('focusin', () => swal.stopTimer());
            popup.addEventListener('focusout', () => swal.resumeTimer());
        },
    });

    return {
        show,
        toast,
        success: (text) => toast(text),
        error: (text) => show({ icon: 'error', text }),
        warning: (text) => show({ icon: 'warning', text }),
        info: (text) => show({ icon: 'info', text }),
        async confirm(text, options = {}) {
            const result = await show({
                icon: 'warning',
                title: 'Are you sure?',
                text,
                showCancelButton: true,
                reverseButtons: true,
                confirmButtonText: 'Yes, continue',
                cancelButtonText: 'Cancel',
                focusCancel: true,
                allowOutsideClick: false,
                ...options,
            });
            return result.isConfirmed === true;
        },
        async showMessages(messages) {
            await Promise.all(messages.map(message => message.icon === 'success'
                ? toast(message.text) : show(message)));
        },
    };
}

// requestSubmit preserves validation, the clicked button, method overrides and submit listeners.
export function bindAlertConfirmations(document, alerts) {
    const pending = new WeakSet();
    const approved = new WeakSet();
    document.addEventListener('submit', async (event) => {
        const form = event.target;
        if (approved.has(form)) {
            approved.delete(form);
            return;
        }
        if (event.defaultPrevented) return;
        const trigger = event.submitter?.hasAttribute('data-confirm') ? event.submitter : form;
        if (!trigger.hasAttribute('data-confirm')) return;
        event.preventDefault();
        if (pending.has(form)) return;
        pending.add(form);
        try {
            const confirmed = await alerts.confirm(trigger.dataset.confirm, {
                title: trigger.dataset.confirmTitle || 'Are you sure?',
                confirmButtonText: trigger.dataset.confirmButton || 'Yes, continue',
            });
            if (!confirmed || !form.isConnected) return;
            approved.add(form);
            if (event.submitter) form.requestSubmit(event.submitter);
            else form.requestSubmit();
        } finally {
            approved.delete(form);
            pending.delete(form);
        }
    }, true);
}

export function deferSweetAlerts(load) {
    let loaded;
    const methods = ['show', 'toast', 'success', 'error', 'warning', 'info', 'confirm', 'showMessages'];

    return Object.fromEntries(methods.map(method => [method, (...args) => {
        loaded ??= Promise.resolve().then(load).then(createSweetAlert).catch(error => {
            console.error('Could not load notification styles and dialogs.', error);
            return createSweetAlert({
                close() {},
                fire(options) {
                    if (options.showCancelButton) {
                        return { isConfirmed: window.confirm(options.text) };
                    }
                    window.alert(options.text || options.titleText);
                    return { isConfirmed: false };
                },
            });
        });
        return loaded.then(alerts => alerts[method](...args));
    }]));
}

export default function installSweetAlerts(Alpine, load) {
    const alerts = deferSweetAlerts(load);
    window.AppAlert = alerts;
    bindAlertConfirmations(document, alerts);
    Alpine.data('sweetAlert', () => ({
        init() {
            const messages = JSON.parse(this.$el.dataset.alerts || '[]');
            if (messages.length) alerts.showMessages(messages);
        },
    }));
}
