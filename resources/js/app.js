import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import recordStatusSwitch from './record-status-switch';
import searchableSelect from './searchable-select';
import installSweetAlerts from './sweet-alert';
import installSidebarNavigation from './sidebar-navigation';
import themeControl from './theme-control';

Alpine.plugin(collapse);
Alpine.data('recordStatusSwitch', recordStatusSwitch);
Alpine.data('searchableSelect', searchableSelect);
Alpine.data('themeControl', themeControl);
installSweetAlerts(Alpine, () => import('./sweet-alert-dialog').then(module => module.default));

document.addEventListener('click', async event => {
    if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;

    const link = event.target.closest?.('a[data-record-form-dialog]');
    if (!link || link.origin !== location.origin || !window.HTMLDialogElement?.prototype.showModal) return;

    event.preventDefault();
    try {
        const { openRecordFormDialog } = await import('./record-form-dialog');
        await openRecordFormDialog(link);
    } catch {
        location.assign(link.href);
    }
});

window.Alpine = Alpine;

const pageComponents = [
    ['[x-modal-form]', () => import('./modal-form').then(module => module.default(Alpine))],
    ['[data-roles-workspace]', () => import('./roles-page').then(module => module.default(Alpine))],
    ['[data-transport-allocation]', () => import('./transport-allocation').then(module => Alpine.data('transportAllocation', module.default))],
    ['[data-student-attendance]', () => import('./student-attendance').then(module => Alpine.data('studentAttendance', module.default))],
];
const componentLoads = new Map();

function preparePage(root) {
    return Promise.all(pageComponents.filter(([selector]) => root.querySelector(selector)).map(([selector, load]) => {
        if (!componentLoads.has(selector)) {
            componentLoads.set(selector, load().catch(error => {
                componentLoads.delete(selector);
                throw error;
            }));
        }
        return componentLoads.get(selector);
    }));
}

async function start() {
    try {
        await preparePage(document);
    } catch (error) {
        console.error('Could not load page controls.', error);
        window.AppAlert.error('Could not load page controls. Please reload the page.');
    }

    Alpine.start();
    installSidebarNavigation(Alpine, preparePage);
}

start();
