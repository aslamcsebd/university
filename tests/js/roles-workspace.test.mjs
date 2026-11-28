import assert from 'node:assert/strict';
import test from 'node:test';
import { effect, reactive, stop } from '@vue/reactivity';
import rolesWorkspace from '../../resources/js/roles-workspace.js';

const modules = [
    { id: 1, key: 'academic', label: 'Academic', pages: [
        { id: 11, key: 'faculties', label: 'Faculties', permissions: [
            { key: 'view.faculties', label: 'View Faculties', action: 'View' },
            { key: 'edit.faculties', label: 'Edit Faculties', action: 'Edit' },
        ] },
        { id: 12, key: 'departments', label: 'Departments', permissions: [
            { key: 'view.departments', label: 'View Departments', action: 'View' },
        ] },
    ] },
    { id: 2, key: 'management', label: 'Management', pages: [
        { id: 21, key: 'roles', label: 'Roles', permissions: [
            { key: 'edit.roles', label: 'Edit Roles', action: 'Edit' },
        ] },
    ] },
];
const allowed = ['view.faculties', 'edit.faculties', 'view.departments'];
const roles = [
    { id: 1, key: 'owned', label: 'Owned role', editable: true, is_super: false, permissions: ['view.faculties', 'edit.roles', 'historical.grant'], update_url: '/roles/1' },
    { id: 2, key: 'empty', label: 'Empty role', editable: true, is_super: false, permissions: [], update_url: '/roles/2' },
    { id: 3, key: 'super_admin', label: 'Super Admin', editable: false, is_super: true, permissions: [] },
];
const workspace = () => reactive(rolesWorkspace(roles, modules, allowed, true, 1));

test('one checkbox updates its page counts without rerunning unrelated checkbox effects', () => {
    const state = workspace();
    state.beginEditing();
    let facultyRuns = 0;
    let departmentRuns = 0;
    const faculty = effect(() => { facultyRuns++; state.isSelected('edit.faculties'); });
    const department = effect(() => { departmentRuns++; state.isSelected('view.departments'); });
    state.togglePermission('edit.faculties');
    assert.equal(facultyRuns, 2);
    assert.equal(departmentRuns, 1);
    assert.equal(state.pageSelectedCount(modules[0], modules[0].pages[0]), 2);
    assert.equal(state.moduleSelectedCount(modules[0]), 2);
    assert.equal(state.activePermissionCount, 2);
    stop(faculty);
    stop(department);
});

test('bulk selection respects the delegation ceiling and preserves existing privileged grants', () => {
    const state = workspace();
    state.beginEditing();
    state.selectAll();
    assert.equal(state.allPermissionsSelected, true);
    assert.equal(state.totalPermissions, 3);
    assert.deepEqual(new Set(state.selectedPermissions), new Set([...allowed, 'edit.roles', 'historical.grant']));
    state.clearSelection();
    assert.deepEqual(new Set(state.selectedPermissions), new Set(['edit.roles', 'historical.grant']));
    assert.equal(state.activePermissionCount, 0);
    state.togglePermission('edit.roles');
    state.togglePermission('unowned.permission');
    assert.deepEqual(new Set(state.selectedPermissions), new Set(['edit.roles', 'historical.grant']));
    state.selectRole(2);
    state.beginEditing();
    state.selectAll();
    assert.deepEqual(new Set(state.selectedPermissions), new Set(allowed));
});

test('page and category switches use the full group when permission search filters its actions', () => {
    const state = workspace();
    state.beginEditing();
    state.clearSelection();
    state.permissionSearch = 'Edit Faculties';
    const module = state.visibleModules[0];
    const page = module.pages[0];
    assert.equal(page.permissions.length, 1);
    state.togglePage(module, page, true);
    assert.equal(state.pageSelectedCount(module, page), 2);
    state.toggleModule(module);
    assert.equal(state.moduleAllSelected(module), true);
    state.toggleModule(module);
    assert.equal(state.moduleSelectedCount(module), 0);
});

test('role switching keeps independent drafts and cancellation restores original flags', () => {
    const state = workspace();
    state.beginEditing();
    state.togglePermission('edit.faculties');
    state.selectRole(2);
    assert.equal(state.isSelected('edit.faculties'), false);
    state.beginEditing();
    state.togglePermission('view.departments');
    state.selectRole(1);
    assert.equal(state.isSelected('edit.faculties'), true);
    assert.equal(state.isSelected('view.departments'), false);
    state.beginEditing();
    state.cancelEditing();
    assert.equal(state.isSelected('edit.faculties'), false);
    assert.equal(state.isEnabled('view.faculties'), true);
    assert.equal(state.hasChanges, false);
});

test('My permissions includes held management permissions and remains read only', () => {
    const state = workspace();
    assert.equal(state.visibleModules.some(module => module.key === 'management'), false);
    state.showOwnPermissions();
    assert.equal(state.totalPermissions, 4);
    assert.equal(state.visibleModules.some(module => module.key === 'management'), true);
    assert.equal(state.pagePermissionKeys(modules[1], modules[1].pages[0]).length, 1);
    state.beginEditing();
    state.toggleAllPermissions(false);
    assert.equal(state.isEditing, false);
    assert.equal(state.isSelected('edit.roles'), true);
    state.selectRole(3);
    state.beginEditing();
    assert.equal(state.isEditing, false);
    assert.equal(state.isReadOnly, true);
});

test('server grant revocation refreshes indexed lists and blocks newly ungrantable keys', () => {
    const state = workspace();
    assert.equal(state.totalPermissions, 3);
    state._applyServerResult({ role: roles[0], allowed_keys: ['view.departments'], can_create: false });
    assert.equal(state.totalPermissions, 1);
    assert.deepEqual(state.visibleModules[0].pages.map(page => page.key), ['departments']);
    assert.equal(state.modulePermissionKeys(modules[0]).length, 1);
    assert.equal(state.pagePermissionKeys(modules[0], modules[0].pages[0]).length, 0);
    state.beginEditing();
    state.togglePermission('edit.faculties');
    assert.equal(state.isSelected('edit.faculties'), false);
    assert.equal(state.canCreate, false);
});

test('failed saves retain the draft and retry saves the existing privileged grants', async () => {
    const state = workspace();
    state.beginEditing();
    state.togglePermission('edit.faculties');
    let payload;
    globalThis.window = { AppAlert: { success() {}, error() {} }, axios: { put: async () => { throw { response: { status: 403, data: { message: 'Permission denied.' } } }; } } };
    assert.equal(await state.savePermissions(), false);
    assert.equal(state.isEditing, true);
    assert.equal(state.isSelected('edit.faculties'), true);
    assert.equal(state.feedback, 'Permission denied.');
    window.axios.put = async (url, data) => {
        payload = data;
        return { data: { role: { ...roles[0], permissions: data.permissions }, allowed_keys: allowed } };
    };
    assert.equal(await state.savePermissions(), true);
    assert.equal(state.isEditing, false);
    assert.equal(state.isEnabled('edit.faculties'), true);
    assert.equal(state.hasChanges, false);
    assert.deepEqual(new Set(payload.permissions), new Set(['view.faculties', 'edit.faculties', 'edit.roles', 'historical.grant']));
});
