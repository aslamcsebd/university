<x-app-layout>
    <x-slot name="title">User Manual</x-slot>

    <div style="padding:32px 32px 56px;background:#f8fafc;min-height:100vh;">

        {{-- Hero --}}
        <div style="background:linear-gradient(135deg,#15382e,#1f6f52);border-radius:18px;padding:30px 32px;color:#fff;margin-bottom:26px;">
            <div style="font-size:12px;letter-spacing:.12em;text-transform:uppercase;color:#bfe2cc;font-weight:700;">Smart University · Guide</div>
            <h1 style="font-size:30px;font-weight:800;margin:8px 0 6px;letter-spacing:-.4px; color:#fff;">User Manual</h1>
            <p style="margin:0;color:#e0eee5;max-width:60ch;font-size:14px;">
                This page explains how the permission system works and shows exactly which pages
                <strong style="color:#fff;">{{ $user->name }}</strong> can open.
            </p>
            <div style="margin-top:14px;display:flex;flex-wrap:wrap;gap:8px;align-items:center;">
                <span style="background:rgba(255,255,255,.14);border:1px solid rgba(255,255,255,.25);padding:4px 12px;border-radius:999px;font-size:12px;font-weight:600;">{{ $user->email }}</span>
                @foreach($roleNames as $role)
                    <span style="background:#bfe2cc;color:#15382e;padding:4px 12px;border-radius:999px;font-size:12px;font-weight:700;">{{ $role }}</span>
                @endforeach
                <span style="background:rgba(255,255,255,.14);border:1px solid rgba(255,255,255,.25);padding:4px 12px;border-radius:999px;font-size:12px;font-weight:600;">{{ $accessibleCount }} / {{ $totalPages }} pages</span>
            </div>
        </div>

        {{-- How it works (text only, no flowchart) --}}
        <div style="background:#fff;border:1px solid #e2e8f0;border-radius:16px;padding:24px 26px;margin-bottom:26px;box-shadow:0 1px 8px rgba(0,0,0,.04);">
            <h2 style="font-size:18px;font-weight:800;color:#0f172a;margin:0 0 4px;">How the system works</h2>
            <p style="color:#64748b;font-size:13px;margin:0 0 16px;">A user can open a page only when the account is active and the user holds every permission the page requires.</p>
            <ul style="margin:0;padding-left:20px;color:#334155;font-size:13px;line-height:1.8;">
                <li><strong>User</strong> gets permissions from <strong>Roles</strong> (many-to-many) and <strong>Direct grants</strong> (many-to-many).</li>
                <li>Every protected route is mapped to required permissions in <code>config/authorization.php</code> and <code>config/permission-pages.php</code>.</li>
                <li><code>PermissionCatalog::canVisit($user, $route)</code> decides access: user must be <code>is_active</code>, not locked, and hold every required permission.</li>
                <li><strong>Super Admin</strong> bypasses all permission checks and sees every page.</li>
                <li>Pages are grouped by category. The sidebar shows only the pages the user can access.</li>
            </ul>
        </div>

        {{-- Access flowchart --}}
        <div style="background:#fff;border:1px solid #e2e8f0;border-radius:16px;padding:24px 26px;margin-bottom:26px;box-shadow:0 1px 8px rgba(0,0,0,.04);">
            <h2 style="font-size:18px;font-weight:800;color:#0f172a;margin:0 0 4px;">Access flowchart</h2>
            <p style="color:#64748b;font-size:13px;margin:0 0 16px;">Every sign-in follows this path. Two checks decide whether a page opens: the account must be active, and the user must hold every permission the page requires. Super Admin skips both checks.</p>

            <svg viewBox="0 0 760 400" role="img" aria-label="Access flowchart: sign in, check account active, check permissions, page opens or is denied" style="width:100%;height:auto;max-width:760px;display:block;margin:0 auto;font-family:system-ui,-apple-system,sans-serif;">
                <defs>
                    <marker id="arrow" viewBox="0 0 10 10" refX="9" refY="5" markerWidth="7" markerHeight="7" orient="auto-start-reverse">
                        <path d="M0,0 L10,5 L0,10 z" fill="#64748b"></path>
                    </marker>
                </defs>

                {{-- Sign In --}}
                <rect x="185" y="8" width="230" height="38" rx="19" fill="#15382e"></rect>
                <text x="300" y="32" text-anchor="middle" font-size="14" font-weight="700" fill="#ffffff">Sign In</text>
                <line x1="300" y1="46" x2="300" y2="68" stroke="#64748b" stroke-width="2" marker-end="url(#arrow)"></line>

                {{-- Decision 1: account active --}}
                <polygon points="300,70 452,120 300,170 148,120" fill="#fffbeb" stroke="#f59e0b" stroke-width="2"></polygon>
                <text x="300" y="114" text-anchor="middle" font-size="13" font-weight="700" fill="#92400e">Account active</text>
                <text x="300" y="133" text-anchor="middle" font-size="13" font-weight="700" fill="#92400e">&amp; not locked?</text>

                {{-- No → Access Denied --}}
                <text x="462" y="110" font-size="12" font-weight="700" fill="#b91c1c">No</text>
                <line x1="452" y1="120" x2="512" y2="120" stroke="#64748b" stroke-width="2" marker-end="url(#arrow)"></line>
                <rect x="520" y="100" width="200" height="40" rx="10" fill="#fef2f2" stroke="#fecaca" stroke-width="2"></rect>
                <text x="620" y="125" text-anchor="middle" font-size="14" font-weight="700" fill="#991b1b">Access Denied</text>

                {{-- Yes → Decision 2 --}}
                <text x="310" y="188" font-size="12" font-weight="700" fill="#15803d">Yes</text>
                <line x1="300" y1="170" x2="300" y2="196" stroke="#64748b" stroke-width="2" marker-end="url(#arrow)"></line>

                {{-- Decision 2: permissions --}}
                <polygon points="300,200 452,250 300,300 148,250" fill="#fffbeb" stroke="#f59e0b" stroke-width="2"></polygon>
                <text x="300" y="244" text-anchor="middle" font-size="13" font-weight="700" fill="#92400e">Has all required</text>
                <text x="300" y="263" text-anchor="middle" font-size="13" font-weight="700" fill="#92400e">permissions?</text>

                {{-- No → Page Locked --}}
                <text x="462" y="240" font-size="12" font-weight="700" fill="#b91c1c">No</text>
                <line x1="452" y1="250" x2="512" y2="250" stroke="#64748b" stroke-width="2" marker-end="url(#arrow)"></line>
                <rect x="520" y="230" width="200" height="40" rx="10" fill="#fef2f2" stroke="#fecaca" stroke-width="2"></rect>
                <text x="620" y="255" text-anchor="middle" font-size="14" font-weight="700" fill="#991b1b">Page Locked / Hidden</text>

                {{-- Yes → Page Opens --}}
                <text x="310" y="318" font-size="12" font-weight="700" fill="#15803d">Yes</text>
                <line x1="300" y1="300" x2="300" y2="324" stroke="#64748b" stroke-width="2" marker-end="url(#arrow)"></line>
                <rect x="170" y="330" width="260" height="40" rx="10" fill="#dcfce7" stroke="#86efac" stroke-width="2"></rect>
                <text x="300" y="355" text-anchor="middle" font-size="14" font-weight="700" fill="#166534">Page Opens in Sidebar</text>
            </svg>

            <p style="color:#64748b;font-size:12px;margin:14px 0 0;text-align:center;">Super Admin bypasses both checks and sees every page.</p>
        </div>

        {{-- Sign-in to Sign-out flow (serial, role-wise) --}}
        <div style="background:#fff;border:1px solid #e2e8f0;border-radius:16px;padding:24px 26px;margin-bottom:26px;box-shadow:0 1px 8px rgba(0,0,0,.04);">
            <h2 style="font-size:18px;font-weight:800;color:#0f172a;margin:0 0 4px;">Sign-in to Sign-out · serial flow (role-wise)</h2>
            <p style="color:#64748b;font-size:13px;margin:0 0 16px;">Follow the numbers in order. Each step shows which role logs in and which pages they touch. All {{ $totalPages }} sidebar pages are covered.</p>

            @foreach($roadmap as $phase)
                <div style="border:1px solid #e2e8f0;border-radius:12px;margin-bottom:14px;overflow:hidden;">
                    <div style="display:flex;align-items:center;gap:12px;background:#f1f5f9;padding:11px 16px;">
                        <span style="width:26px;height:26px;border-radius:50%;background:#4f46e5;color:#fff;font-size:13px;font-weight:800;display:inline-flex;align-items:center;justify-content:center;">{{ $phase['step'] }}</span>
                        <div style="font-size:14px;font-weight:800;color:#0f172a;">{{ $phase['title'] }}</div>
                        <span style="margin-left:auto;font-size:11px;font-weight:700;color:#4f46e5;background:#eef2ff;padding:3px 10px;border-radius:999px;">{{ $phase['role'] }}</span>
                    </div>
                    <ol style="margin:0;padding:10px 16px 10px 34px;">
                        @foreach($phase['items'] as $item)
                            <li style="padding:5px 0;font-size:13px;color:#334155;">
                                <strong style="color:#0f172a;">{{ $item['label'] }}</strong> — {{ $item['description'] }}
                            </li>
                        @endforeach
                    </ol>
                </div>
            @endforeach
        </div>

        {{-- Your page access --}}
        <div style="background:#fff;border:1px solid #e2e8f0;border-radius:16px;padding:24px 26px;margin-bottom:26px;box-shadow:0 1px 8px rgba(0,0,0,.04);">
            <h2 style="font-size:18px;font-weight:800;color:#0f172a;margin:0 0 4px;">Your page access</h2>
            <p style="color:#64748b;font-size:13px;margin:0 0 18px;">Pages you can open are highlighted. Locked pages need extra permissions from an administrator.</p>

            @foreach($grouped as $category => $items)
                @php($allowed = collect($items)->where('allowed', true)->count())
                <div style="margin-bottom:18px;">
                    <div style="display:flex;align-items:center;gap:10px;margin-bottom:10px;">
                        <h3 style="font-size:14px;font-weight:800;color:#0f172a;margin:0;">{{ $categories[$category] ?? Str::headline($category) }}</h3>
                        <span style="font-size:11px;font-weight:700;color:#4f46e5;background:#eef2ff;padding:2px 9px;border-radius:999px;">{{ $allowed }}/{{ count($items) }}</span>
                    </div>
                    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(190px,1fr));gap:8px;">
                        @foreach($items as $item)
                            @if($item['allowed'])
                                <div style="border:1px solid #c7d2fe;background:#eef2ff;border-radius:10px;padding:9px 12px;font-size:13px;font-weight:600;color:#3730a3;display:flex;align-items:center;gap:7px;">
                                    <span style="color:#4f46e5;">✓</span> {{ $item['label'] }}
                                </div>
                            @else
                                <div style="border:1px solid #e2e8f0;background:#f8fafc;border-radius:10px;padding:9px 12px;font-size:13px;color:#94a3b8;display:flex;align-items:center;gap:7px;">
                                    <span>🔒</span> {{ $item['label'] }}
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Legend --}}
        <div style="display:flex;gap:18px;flex-wrap:wrap;color:#64748b;font-size:12px;">
            <span style="display:inline-flex;align-items:center;gap:6px;"><span style="width:14px;height:14px;border-radius:4px;background:#eef2ff;border:1px solid #c7d2fe;display:inline-block;"></span> Allowed page</span>
            <span style="display:inline-flex;align-items:center;gap:6px;"><span>🔒</span> Needs permission</span>
        </div>
    </div>
</x-app-layout>