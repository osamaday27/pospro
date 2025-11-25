@extends('layouts.master')

@section('title', __('security.dashboard_title') ?? 'لوحة الأمان والصلاحيات')

@section('content')
<div style="direction: rtl; margin-bottom: 30px;">
@can('security.manage')
    {{-- Alerts --}}
    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-2 small">
            <i class="ri-check-double-line me-1"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if (session()->has('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-2 small">
            <i class="ri-error-warning-line me-1"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @php
        $metrics = $metrics ?? [];
        $usersTotal       = data_get($metrics, 'users_total', 0);
        $usersActive      = data_get($metrics, 'users_active', 0);
        $usersLocked      = data_get($metrics, 'users_locked', 0);
        $rolesTotal       = data_get($metrics, 'roles_total', 0);
        $permissionsTotal = data_get($metrics, 'permissions_total', 0);
        $adminsCount      = data_get($metrics, 'admins_count', 0);
        $lastLoginAt      = data_get($metrics, 'last_login_at');

        $rolesWithCounts      = $rolesWithCounts ?? collect();
        $sensitivePermissions = $sensitivePermissions ?? collect();
        $recentLogins         = $recentLogins ?? collect();
    @endphp

    <style>
        :root {
            --bg: #f5f7fb;
            --card: #ffffff;
            --text: #0f172a;
            --muted: #6b7280;
            --border: #e2e8f0;
            --radius: 18px;
            --shadow: 0 8px 20px rgba(15, 23, 42, .06);
            --sky: #1a5490;
            --sky-soft: #e0efff;
            --accent: #0ea5e9;
            --danger-soft: #fee2e2;
        }

        body { background-color: var(--bg); }

        .hero-security {
            position: relative;
            background:
                radial-gradient(circle at 10% 20%, #22d3ee 0, rgba(34,211,238,0) 60%),
                radial-gradient(circle at 90% -10%, #38bdf8 0, rgba(56,189,248,0) 55%),
                linear-gradient(135deg, #0f172a, #1a5490);
            border-radius: 24px;
            padding: 18px 22px;
            color: #fff;
            box-shadow: var(--shadow);
            margin-bottom: 18px;
            overflow: hidden;
        }

        .hero-security::after {
            content: "";
            position: absolute;
            inset-inline-end: -40px;
            bottom: -60px;
            width: 220px;
            height: 220px;
            border-radius: 50%;
            background: rgba(15, 23, 42, .22);
        }

        .hero-security__title h1 {
            margin: 0;
            font-size: 1.4rem;
            font-weight: 800;
        }

        .hero-security__title p {
            margin: 4px 0 0;
            font-size: .9rem;
            opacity: .95;
        }

        .hero-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 0.25rem 0.7rem;
            border-radius: 999px;
            background: rgba(15,23,42,.18);
            border: 1px solid rgba(255,255,255,.38);
            font-size: .78rem;
            margin-inline-start: .35rem;
        }

        .kpi-grid {
            display: grid;
            gap: 14px;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            margin-bottom: 18px;
        }

        .kpi-card {
            background: var(--card);
            border-radius: var(--radius);
            border: 1px solid var(--border);
            box-shadow: var(--shadow);
            padding: 14px 14px 10px;
            position: relative;
            overflow: hidden;
        }

        .kpi-card::before {
            content: "";
            position: absolute;
            top: -20px;
            inset-inline-start: -20px;
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: var(--sky-soft);
            opacity: .9;
        }

        .kpi-card__icon {
            position: relative;
            width: 36px;
            height: 36px;
            border-radius: 12px;
            background: linear-gradient(135deg, #eff6ff, #dbeafe);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 8px;
            color: var(--sky);
        }

        .kpi-card__label {
            font-size: .8rem;
            color: var(--muted);
            margin-bottom: 3px;
            position: relative;
        }

        .kpi-card__value {
            font-size: 1.4rem;
            font-weight: 800;
            color: var(--text);
            position: relative;
        }

        .kpi-card__sub {
            font-size: .75rem;
            color: var(--muted);
            position: relative;
        }

        .badge-soft {
            border-radius: 999px;
            font-size: .7rem;
            padding: 0.15rem 0.5rem;
        }

        .badge-soft-success { background:#ecfdf3; color:#16a34a; }
        .badge-soft-danger  { background:#fef2f2; color:#b91c1c; }
        .badge-soft-warning { background:#fffbeb; color:#b45309; }
        .badge-soft-info    { background:#e0f2fe; color:#0369a1; }

        .section-title {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 6px;
        }

        .section-title h5 {
            font-size: .95rem;
            font-weight: 700;
            margin: 0;
        }

        .panel {
            background: var(--card);
            border-radius: var(--radius);
            border: 1px solid var(--border);
            box-shadow: var(--shadow);
            padding: 12px 14px;
            height: 100%;
        }

        .table-sm th,
        .table-sm td {
            font-size: .78rem;
            vertical-align: middle;
        }

        .chip-perm {
            display:inline-flex;
            align-items:center;
            gap:4px;
            padding:.15rem .55rem;
            border-radius:999px;
            background:#f9fafb;
            border:1px dashed #e5e7eb;
            font-size:.72rem;
            margin:2px;
        }

        .role-pill {
            display:inline-flex;
            align-items:center;
            gap:4px;
            padding:.18rem .6rem;
            border-radius:999px;
            background:#eff6ff;
            color:#1d4ed8;
            font-size:.75rem;
            margin:2px 0;
        }

        .activity-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            display:inline-block;
            margin-inline-end:4px;
        }
        .activity-dot.success { background:#16a34a; }
        .activity-dot.danger  { background:#b91c1c; }
    </style>

    {{-- HERO --}}
    <div class="hero-security mb-3">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
            <div class="hero-security__title">
                <h1>{{ __('security.dashboard_title') ?? 'لوحة الأمان والصلاحيات' }}</h1>
                <p>{{ __('security.dashboard_subtitle') ?? 'نظرة شاملة على المستخدمين، الأدوار، والصلاحيات الحساسة في النظام.' }}</p>
            </div>
            <div class="text-end">
                <div class="mb-1">
                    <span class="hero-chip">
                        <i class="ri-shield-keyhole-line"></i>
                        {{ __('security.dashboard_chip_roles') ?? 'الأدوار' }}: {{ $rolesTotal }}
                    </span>
                    <span class="hero-chip">
                        <i class="ri-key-2-line"></i>
                        {{ __('security.dashboard_chip_permissions') ?? 'الصلاحيات' }}: {{ $permissionsTotal }}
                    </span>
                </div>
                @if($lastLoginAt)
                    <div class="small">
                        <i class="ri-time-line me-1"></i>
                        {{ __('security.dashboard_last_login') ?? 'آخر تسجيل دخول في النظام' }}:
                        {{ \Carbon\Carbon::parse($lastLoginAt)->format('Y-m-d H:i') }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- KPI --}}
    <div class="kpi-grid">
        <div class="kpi-card">
            <div class="kpi-card__icon">
                <i class="mdi mdi-account-multiple-outline"></i>
            </div>
            <div class="kpi-card__label">{{ __('security.kpi_users_total_label') ?? 'إجمالي المستخدمين' }}</div>
            <div class="d-flex justify-content-between align-items-end">
                <div>
                    <div class="kpi-card__value">{{ $usersTotal }}</div>
                    <div class="kpi-card__sub">
                        {{ __('security.kpi_users_active_sub') ?? 'مستخدم فعّال' }}:
                        <strong>{{ $usersActive }}</strong>
                    </div>
                </div>
                <span class="badge-soft {{ $usersLocked > 0 ? 'badge-soft-danger' : 'badge-soft-success' }}">
                    <i class="ri-lock-line me-1"></i>
                    {{ __('security.kpi_users_locked') ?? 'مستخدمين مقيدين' }}: {{ $usersLocked }}
                </span>
            </div>
        </div>

        <div class="kpi-card">
            <div class="kpi-card__icon">
                <i class="mdi mdi-shield-account-outline"></i>
            </div>
            <div class="kpi-card__label">{{ __('security.kpi_roles_permissions_label') ?? 'أدوار وصلاحيات' }}</div>
            <div class="d-flex justify-content-between align-items-end">
                <div>
                    <div class="kpi-card__value">{{ $rolesTotal }}</div>
                    <div class="kpi-card__sub">
                        {{ __('security.kpi_roles_permissions_sub') ?? 'إجمالي الصلاحيات' }}:
                        <strong>{{ $permissionsTotal }}</strong>
                    </div>
                </div>
                <span class="badge-soft badge-soft-info">
                    <i class="ri-shield-star-line me-1"></i>
                    {{ __('security.kpi_admins_label') ?? 'عدد المدراء' }}: {{ $adminsCount }}
                </span>
            </div>
        </div>

        <div class="kpi-card">
            <div class="kpi-card__icon">
                <i class="mdi mdi-alert-decagram-outline"></i>
            </div>
            <div class="kpi-card__label">{{ __('security.kpi_sensitive_label') ?? 'صلاحيات حساسة' }}</div>
            <div class="d-flex justify-content-between align-items-end">
                <div>
                    <div class="kpi-card__value">{{ $sensitivePermissions->count() }}</div>
                    <div class="kpi-card__sub">
                        {{ __('security.kpi_sensitive_sub') ?? 'صلاحيات تتعلق بالإعدادات والمالية والأمان' }}
                    </div>
                </div>
                <a href="{{ route('security.roles.index') }}" class="btn btn-sm btn-link text-decoration-none">
                    {{ __('security.kpi_sensitive_link') ?? 'إدارة الأدوار' }}
                </a>
            </div>
        </div>
    </div>

    {{-- ROW 1: Roles & Sensitive permissions --}}
    <div class="row g-3 mb-3">
        <div class="col-xl-6">
            <div class="panel">
                <div class="section-title">
                    <h5><i class="mdi mdi-shield-account-outline me-1"></i>{{ __('security.roles_section_title') ?? 'الأدوار وعدد المستخدمين' }}</h5>
                    <small>{{ __('security.roles_section_sub') ?? 'توزيع المستخدمين حسب الأدوار' }}</small>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead class="table-light">
                        <tr>
                            <th>{{ __('security.col_role_name') ?? 'الدور' }}</th>
                            <th class="text-center">{{ __('security.col_users_count') ?? 'المستخدمون' }}</th>
                            <th class="text-center">{{ __('security.col_perms_count') ?? 'الصلاحيات' }}</th>
                            <th class="text-end">{{ __('security.col_actions') ?? 'إجراءات' }}</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($rolesWithCounts as $role)
                            <tr>
                                <td>
                                    <span class="role-pill">
                                        <i class="ri-shield-user-line"></i> {{ $role->name }}
                                    </span>
                                </td>
                                <td class="text-center">{{ $role->users_count }}</td>
                                <td class="text-center">{{ $role->permissions_count }}</td>
                                <td class="text-end">
                                    <a href="{{ route('security.roles.show', $role->id) }}"
                                       class="btn btn-sm btn-soft-primary">
                                        <i class="ri-eye-line"></i>
                                    </a>
                                    <a href="{{ route('security.roles.edit', $role->id) }}"
                                       class="btn btn-sm btn-soft-secondary">
                                        <i class="ri-pencil-line"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">
                                    {{ __('security.roles_section_empty') ?? 'لا توجد أدوار بعد.' }}
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Sensitive permissions --}}
        <div class="col-xl-6">
            <div class="panel">
                <div class="section-title">
                    <h5><i class="mdi mdi-alert-decagram-outline me-1 text-danger"></i>{{ __('security.sensitive_section_title') ?? 'صلاحيات حساسة' }}</h5>
                    <small>{{ __('security.sensitive_section_sub') ?? 'داعي الحذر عند منح هذه الصلاحيات' }}</small>
                </div>
                @if($sensitivePermissions->isEmpty())
                    <div class="text-center text-muted small py-3">
                        {{ __('security.sensitive_section_empty') ?? 'لا توجد صلاحيات حساسة محدّدة بعد.' }}
                    </div>
                @else
                    <div class="mb-2">
                        @foreach($sensitivePermissions as $perm)
                            <span class="chip-perm">
                                <i class="ri-key-2-line"></i>{{ $perm->name }}
                            </span>
                        @endforeach
                    </div>
                @endif
                <div class="small text-muted">
                    <i class="ri-information-line me-1"></i>
                    {{ __('security.sensitive_hint') ?? 'يفضّل ربط هذه الصلاحيات بأدوار محددة بعدد مستخدمين محدود.' }}
                </div>
            </div>
        </div>
    </div>

    {{-- ROW 2: Recent logins (لو متوفر جدول) --}}
    <div class="row g-3">
        <div class="col-xl-12">
            <div class="panel">
                <div class="section-title">
                    <h5><i class="mdi mdi-history me-1"></i>{{ __('security.logins_section_title') ?? 'أحدث محاولات تسجيل الدخول' }}</h5>
                    <small>{{ __('security.logins_section_sub') ?? 'عرض آخر الأنشطة الخاصة بالدخول إلى النظام' }}</small>
                </div>
                @if($recentLogins->isEmpty())
                    <div class="text-center text-muted small py-3">
                        {{ __('security.logins_section_empty') ?? 'لا توجد سجلات دخول متاحة.' }}
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>{{ __('security.col_login_user') ?? 'المستخدم' }}</th>
                                    <th>{{ __('security.col_login_ip') ?? 'عنوان IP' }}</th>
                                    <th>{{ __('security.col_login_agent') ?? 'المتصفح / الجهاز' }}</th>
                                    <th>{{ __('security.col_login_status') ?? 'الحالة' }}</th>
                                    <th class="text-end">{{ __('security.col_login_time') ?? 'الوقت' }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentLogins as $log)
                                    @php
                                        $ok = (bool)($log->success ?? true);
                                    @endphp
                                    <tr>
                                        <td>{{ $log->user_name ?? $log->user_id ?? '-' }}</td>
                                        <td>{{ $log->ip_address ?? '-' }}</td>
                                        <td>
                                            <span class="text-truncate d-inline-block" style="max-width:260px;">
                                                {{ $log->user_agent ?? '-' }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($ok)
                                                <span class="badge-soft badge-soft-success">
                                                    <span class="activity-dot success"></span>
                                                    {{ __('security.login_status_success') ?? 'ناجح' }}
                                                </span>
                                            @else
                                                <span class="badge-soft badge-soft-danger">
                                                    <span class="activity-dot danger"></span>
                                                    {{ __('security.login_status_failed') ?? 'فاشل' }}
                                                </span>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            {{ \Carbon\Carbon::parse($log->created_at)->format('Y-m-d H:i') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endcan
</div>
@endsection
