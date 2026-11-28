export default function transportAllocation(stops, previousStop) {
    return {
        init() {
            this.$nextTick(() => this.updateRoute(previousStop));
        },
        switchPerson(type) {
            this.$refs.studentField.classList.toggle('hidden', type !== 'student');
            this.$refs.staffField.classList.toggle('hidden', type !== 'staff');
        },
        updateRoute(selectedStop = '') {
            const option = this.$refs.route.selectedOptions[0];
            const stopSelect = this.$refs.stop;
            const routeId = option?.value;
            this.$refs.routeInfo.classList.toggle('hidden', !routeId);

            stopSelect.replaceChildren(new Option(routeId ? '— No specific stop —' : '— Select Route first —', ''));
            if (!routeId) return;

            const fare = Number(option.dataset.fare) || 0;
            this.$refs.vehicle.textContent = option.dataset.vehicle || '—';
            this.$refs.locations.textContent = `${option.dataset.from || '—'} → ${option.dataset.to || '—'}`;
            this.$refs.fare.textContent = fare > 0 ? `$${fare.toFixed(2)} / month` : 'Free';
            for (const stop of stops[routeId] ?? []) {
                const label = stop.time ? `${stop.name} (${stop.time})` : stop.name;
                stopSelect.add(new Option(label, stop.id, false, stop.id === selectedStop));
            }
        },
    };
}
