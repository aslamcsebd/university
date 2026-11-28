export default function recordStatusSwitch(url, active, label) {
    return {
        active,
        label,
        busy: false,
        error: '',
        async save() {
            if (this.busy) return;
            this.busy = true;
            this.error = '';
            try {
                const response = await fetch(url, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({ is_active: !this.active }),
                });
                const data = await response.json();
                if (!response.ok) {
                    this.error = response.status >= 500
                        ? 'Unable to save the status. Please try again.'
                        : data.errors?.is_active?.[0] || data.message || 'Unable to update status.';
                    globalThis.AppAlert?.error(this.error);
                    return;
                }
                this.active = data.active;
                globalThis.AppAlert?.success(`${this.label} is now ${this.active ? 'active' : 'inactive'}.`);
            } catch {
                this.error = 'Unable to update status. Please try again.';
                globalThis.AppAlert?.error(this.error);
            } finally {
                this.busy = false;
            }
        },
    };
}
