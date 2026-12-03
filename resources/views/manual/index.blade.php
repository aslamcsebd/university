<x-app-layout>
    <x-slot name="title">User Manual</x-slot>

    @push('scripts')
        <script type="module">
            import mermaid from 'https://cdn.jsdelivr.net/npm/mermaid@10.9.1/dist/mermaid.esm.min.mjs';
            mermaid.initialize({ startOnLoad: false, theme: 'base', securityLevel: 'loose' });
            document.querySelectorAll('.mermaid').forEach((el) => {
                el.removeAttribute('data-processed');
            });
            mermaid.run({ querySelector: '.mermaid' });
        </script>
    @endpush

    <div style="padding:32px 32px 56px;background:#f8fafc;min-height:100vh;">

        {{-- Hero --}}
        <div style="background:linear-gradient(135deg,#15382e,#1f6f52);border-radius:18px;padding:30px 32px;color:#fff;margin-bottom:26px;">
            <div style="font-size:12px;letter-spacing:.12em;text-transform:uppercase;color:#bfe2cc;font-weight:700;">Smart University · Guide</div>
            <h1 style="font-size:30px;font-weight:800;margin:8px 0 6px;letter-spacing:-.4px;">User Manual</h1>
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

        {{-- How it works --}}
        <div style="background:#fff;border:1px solid #e2e8f0;border-radius:16px;padding:24px 26px;margin-bottom:26px;box-shadow:0 1px 8px rgba(0,0,0,.04);">
            <h2 style="font-size:18px;font-weight:800;color:#0f172a;margin:0 0 4px;">How the system works</h2>
            <p style="color:#64748b;font-size:13px;margin:0 0 16px;">A user can open a page only when the account is active and the user holds every permission the page requires.</p>
            <div class="mermaid" style="background:#f8fafc;border:1px solid #eef2f7;border-radius:12px;padding:16px;">
flowchart TD
    U[User] --> R[Assigned Roles]
    U --> D[Direct Permissions]
    R --> P[Effective Permissions]
    D --> P
    U --> S{Account active and not locked?}
    S -- No --> X[Access Denied]
    S -- Yes --> C{Holds every required permission?}
    P --> C
    C -- No --> X
    C -- Yes --> A[Page Visible and Allowed]
    U -. super_admin bypass .-> A
            </div>
        </div>

        {{-- Full system step by step --}}
        <div style="background:#fff;border:1px solid #e2e8f0;border-radius:16px;padding:24px 26px;margin-bottom:26px;box-shadow:0 1px 8px rgba(0,0,0,.04);">
            <h2 style="font-size:18px;font-weight:800;color:#0f172a;margin:0 0 4px;">Full system · step by step (how any user visits a page)</h2>
            <p style="color:#64748b;font-size:13px;margin:0 0 16px;">Follow the numbers from login to opening a page. Every page is protected by the same check.</p>
            <div class="mermaid" style="background:#f8fafc;border:1px solid #eef2f7;border-radius:12px;padding:16px;">
flowchart TD
    A[1. User opens the website] --> B{2. Logged in?}
    B -- No --> C[3. Login page]
    C --> D[Enter email and password]
    D --> E{Valid and active account?}
    E -- No --> C
    E -- Yes --> F[4. Dashboard loads]
    B -- Yes --> F
    F --> G[5. Sidebar shows only allowed menu items]
    G --> H[6. User clicks a page]
    H --> I[7. AuthorizeModule middleware runs]
    I --> J{Account active and not locked?}
    J -- No --> X[403 Access Denied]
    J -- Yes --> K{Route has a permission rule?}
    K -- No --> X
    K -- Yes --> L{Holds every required permission?}
    L -- No --> X
    L -- Yes --> M[8. Page renders with its data]
    M --> N[9. User acts: create / edit / delete as allowed]
            </div>
        </div>

        {{-- How permissions are granted --}}
        <div style="background:#fff;border:1px solid #e2e8f0;border-radius:16px;padding:24px 26px;margin-bottom:26px;box-shadow:0 1px 8px rgba(0,0,0,.04);">
            <h2 style="font-size:18px;font-weight:800;color:#0f172a;margin:0 0 4px;">How access is granted (admin side)</h2>
            <p style="color:#64748b;font-size:13px;margin:0 0 16px;">Super Admin builds roles and permissions, then assigns them to users. A user's effective permissions decide every page.</p>
            <div class="mermaid" style="background:#f8fafc;border:1px solid #eef2f7;border-radius:12px;padding:16px;">
flowchart LR
    SA[Super Admin] --> R[Create Roles]
    SA --> P[Create Permissions]
    R --> RG[Assign permissions to role]
    SA --> U[Create Users]
    U --> AR[Assign role to user]
    U --> DG[Optional direct grant]
    RG --> EFF[Effective permissions]
    AR --> EFF
    DG --> EFF
    EFF --> PAGE[Page access decided for that user]
            </div>
        </div>

        {{-- Setup roadmap: empty system -> all pages, in order --}}
        <div style="background:#fff;border:1px solid #e2e8f0;border-radius:16px;padding:24px 26px;margin-bottom:26px;box-shadow:0 1px 8px rgba(0,0,0,.04);">
            <h2 style="font-size:18px;font-weight:800;color:#0f172a;margin:0 0 4px;">System setup roadmap · empty system to all {{ $totalPages }} pages</h2>
            <p style="color:#64748b;font-size:13px;margin:0 0 16px;">Follow the steps in order. Each step says which user (role) logs in and what to fill, so every page is touched part by part.</p>
            <div class="mermaid" style="background:#f8fafc;border:1px solid #eef2f7;border-radius:12px;padding:16px;margin-bottom:18px;">
flowchart LR
    S1[1 Sign in] --> S2[2 University structure]
    S2 --> S3[3 Access control]
    S3 --> S4[4 Settings]
    S4 --> S5[5 Admissions]
    S5 --> S6[6 Students]
    S6 --> S7[7 Staff and HR]
    S7 --> S8[8 Payroll]
    S8 --> S9[9 Academic delivery]
    S9 --> S10[10 Exams and results]
    S10 --> S11[11 Fees and payments]
    S11 --> S12[12 Finance]
    S12 --> S13[13 Hostel]
    S13 --> S14[14 Transport]
    S14 --> S15[15 Library]
    S15 --> S16[16 Inventory]
    S16 --> S17[17 Front desk]
    S17 --> S18[18 Communication]
    S18 --> S19[19 Reports]
    S19 --> S20[20 Website content]
    S20 --> S21[21 Student portal]
            </div>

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

        {{-- Your access --}}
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