import './bootstrap';
import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import rolesWorkspace from './roles-workspace';
import permissionCategoryPreview from './permission-category-preview';
import recordStatusSwitch from './record-status-switch';

Alpine.plugin(collapse);
Alpine.data('rolesWorkspace', rolesWorkspace);
Alpine.data('permissionCategoryPreview', permissionCategoryPreview);
Alpine.data('recordStatusSwitch', recordStatusSwitch);

window.Alpine = Alpine;
Alpine.start();
