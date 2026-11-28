import './bootstrap';
import rolesWorkspace from './roles-workspace';
import permissionCategoryPreview from './permission-category-preview';

export default function registerRolesPage(Alpine) {
    Alpine.data('rolesWorkspace', rolesWorkspace);
    Alpine.data('permissionCategoryPreview', permissionCategoryPreview);
}
