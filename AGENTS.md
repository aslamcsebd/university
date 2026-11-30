# Project workflow

- After completing each task that changes project code, run `npm run build` from the project root as the final verification step.
- Include the frontend build result in the final response. Fix failures caused by your changes and report any remaining blocker.

# Page performance

- Treat page-load performance as a requirement across the application. For changes to shared layouts, navigation, or assets, check sign-in, the authenticated menu pages, and sign-out. For page-specific changes, check the affected page with realistic records and permissions.
- Compare before and after using the same environment and dataset. Measure server response time, database query count, and browser render or asset loading where relevant. Report what was measured and any remaining slow pages.
- Select the fields needed by the page, eager-load displayed relationships in batches, and paginate large lists. Investigate repeated queries and use indexed filters for large tables. Keep counts, filters, validation, and workflow behavior correct.
- Load only the JavaScript, styles, images, and page data needed for the current screen. Defer optional features and external requests so they cannot block the first render. Use the production Vite build when checking asset loading.
- Preserve authorization, creator isolation, session behavior, and freshness after writes. Verify permission revocation when optimizing access checks or introducing caches.

# Application record lifecycle

- Application data tables require `status`, `created_by`, and `deleted_at`. New status columns default to `active`; preserve existing workflow statuses and their defaults.
- Application models extend `App\Models\ApplicationModel`; the authenticatable User model uses `HasRecordLifecycle`. These models stamp the authenticated creator on creation, protect creator ownership on edits, and use soft deletes. Keep creator IDs and deletion timestamps out of request input and controller assignments.
- Keep existing `is_active` controls consistent with `status` through the shared model behavior. Exclude authorization tables, framework tables, and pivot tables from this lifecycle convention.
- Keep deleted records in unique-number generation and preserve attachments during soft deletion. Unknown historical creators remain null.
- Record switches use only Active/Inactive. Workflow models use a separate `is_active` flag so switching activity never changes an approval, payment, attendance, or enrollment outcome.
- Add the shared `record-status-switch` component to new record lists and register fixed model/page mappings in `config/record-status.php`. Status routes require the page's view and edit permissions; retain user ownership and administrator protections.

# New pages and permission registration

- Every new application page must be added to `config/permission-pages.php` with a stable unique key, category, readable label, and named route prefix. Put it in the intended page order; the registry synchronizes that serial order into `permission_pages.sort_order`.
- Keep protected routes under `auth` and `AuthorizeModule`. Standard named CRUD routes (`index`, `show`, `create`, `store`, `edit`, `update`, `destroy`) automatically generate the necessary page/action permissions during `php artisan permissions:sync`; do not create actions the page does not support. A GET route whose name exactly matches the declared page prefix also registers View, even without an `.index` suffix.
- Explicitly map custom actions in `authorization.routes` or the page's `actions` map, with required data/management permissions. Unknown custom actions stay denied. Use `@access` for links/buttons so frontend and backend use the same route rules.
- When adding/changing a page, run `php artisan config:clear`, then `php artisan permissions:sync` after migrations. Verify its page fieldset and route access. Registration is a development/deployment step, not a database write on every web request.
- New permissions are not assigned to ordinary roles or users by sync. Super Admin automatically has every registered permission. New user-created roles start empty; an authorized administrator explicitly selects grants in Roles & Permissions. Do not copy new grants to Admin, Manager, Teacher, Student, or all users by default.
- Dashboard cards belong in `authorization.dashboard_cards`, with a meaningful label and required data permissions. Cards are gated by their `requires` data permissions (the `view.dashboard-*` permission is informational and auto-granted to Super Admin). Check the data permissions before loading a card's data and displaying it; never rely only on hiding HTML.
- Preserve stable permission keys, IDs, custom labels, role grants and direct user grants. The page-permission migration performs the existing-data conversion once; do not add legacy grant expansion to normal synchronization or runtime authorization.
- For authorization changes, verify denied access, permitted access, page isolation, grant revocation and privilege-escalation protection. Do not run mobile/responsive browser checks unless the user requests them.
- Permission lifecycle is mandatory in both directions. Any new page must be registered in `config/permission-pages.php`, and any new dashboard card in `authorization.dashboard_cards` with its `requires` data permissions, before the page or card is added. Never add a page or card without a permission gate.
- When removing a page, card, route, or feature, also remove its entries from `config/permission-pages.php`, `authorization.dashboard_cards`, `authorization.routes` (and the sidebar config) in the same change, then run `php artisan config:clear` and `php artisan permissions:sync`. Do not leave orphaned permission entries behind.

# Creator ownership and delegation

- Users and roles record immutable `created_by` from the authenticated creator on the server. Do not accept creator IDs from request input or change the original record's ownership on edit/duplicate; new copies belong to the copier. System/unauthenticated records may have no creator.
- Non-super administrators may list, view, edit, delete, assign and duplicate only the users/roles they directly created, with the required action permissions. Super Admin can access all creators and unowned records. Use explicit `visibleTo` scopes and policies; do not add global scopes that would break permission inheritance from assigned roles.
- Apply creator filtering to related role dropdowns, user detail role names, role member counts and Dashboard user/role records/counts. Existing foreign/system role assignments may be preserved on user edit without exposing or newly assigning them.
- Delegate only keys in the actor's current effective permissions, whether through role creation/editing/duplication, role assignment or direct user grants. A user holding 100 permissions cannot delegate any of the other permissions. Existing privileged grants remain controlled by Super Admin.
- In the role editor, show/count only permissions the actor can delegate; hide unrelated categories/pages. My permissions is a read-only view of the actor's own active/custom permissions, including held management permissions that cannot be delegated. Super Admin can see the complete catalog. Never use the global catalog total as an ordinary actor's assignment limit.
- Student/Teacher/Staff account creation must stamp the creator and validate default role permissions against the creator's grants before creating the account. Never let an automatic default role bypass the delegation ceiling.
- Backfill legacy creators only from explicit creation audit events. Do not infer ownership from later editors, arbitrary administrators or permission updates. Unknown creators remain visible to Super Admin only.

# Page layout: modals and URL-driven tabs

- Small create/edit forms must open in a modal, never navigate to a separate create page. Use the dual-mode Alpine modal pattern (`open`/`mode`/`id`/`form`, `openCreate()`, `openEdit(id, data)`, `:action` switching `store` vs `update/{id}`, hidden `_method`), the shared `x-modal` component, or the `data-record-form-dialog` attribute. Do not add new standalone `create.blade.php` pages for small forms.
- Any page with multiple tabs must drive the active tab from the URL query string (e.g. `?tab=materials`), not from Alpine-only state. Render the active tab server-side with `@if($tab === '...')` and load only that tab's records in the controller; never eager-load every tab's dataset on one request.
- Tab links are real anchors to `route('page.index', ['tab' => '...'])` with an active class based on the server `$tab`. Pagination and filters use `->withQueryString()` so the tab survives paging.
- After a create/update/delete on a tabbed page, redirect back to the same tab. `back()` preserves the `?tab=` query from the referer; when a redirect target is built explicitly, include the current tab.
- Keep counts in tab labels only for the active tab (the only one loaded); inactive tabs show the plain label.
