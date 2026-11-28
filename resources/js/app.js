import './bootstrap';
import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import rolesWorkspace from './roles-workspace';
import permissionCategoryPreview from './permission-category-preview';
import recordStatusSwitch from './record-status-switch';
import Swal from 'sweetalert2/dist/sweetalert2.esm.js';
import installSweetAlerts from './sweet-alert';

Alpine.plugin(collapse);
Alpine.data('rolesWorkspace', rolesWorkspace);
Alpine.data('permissionCategoryPreview', permissionCategoryPreview);
Alpine.data('recordStatusSwitch', recordStatusSwitch);
installSweetAlerts(Alpine, Swal);

window.Alpine = Alpine;
Alpine.start();
