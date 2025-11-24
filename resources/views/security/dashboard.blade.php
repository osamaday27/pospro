@extends('layouts.master')

@section('title', trans('main_trans.security_dashboard') ?? 'إدارة المستخدمين والأدوار')

@section('content')
<div class="container-fluid px-3" dir="rtl">

    {{-- Alerts --}}
    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-2 small">
            <i class="ri-check-double-line me-1"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-2 small">
            <i class="ri-error-warning-line me-1"></i>
            <strong>{{ trans('main_trans.input_errors') ?? 'يوجد بعض الأخطاء في الإدخال' }}</strong>
            <ul class="mb-0 mt-1 small">
                @foreach ($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @php
        $usersTotal       = data_get($stats, 'users_total', 0);
        $rolesTotal       = data_get($stats, 'roles_total', 0);
        $permsTotal       = data_get($stats, 'permissions_total', 0);
        $usersWithRoles   = data_get($stats, 'users_with_roles', 0);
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
        }

        body { background-color: var(--bg); }

        .hero-security {
            position: relative;
            background:
                radial-gradient(circle at 10% 20%, #22d3ee 0, rgba(34,211,238,0) 60%),
                radial-gradient(circle at 90% -10%, #38bdf8 0, rgba(56,189,248,0) 55%),
                linear-gradient(135deg, #2563eb, #1a5490);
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
            background: rgba(15, 23, 42, .14);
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
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 14px;
            margin-bottom: 18px;
        }

        .kpi-card {
            background: var(--card);
            border-radius: 18px;
            border: 1px solid var(--border);
            box-shadow: var(--shadow);
            padding: 12px 14px;
            position: relative;
            overflow: hidden;
        }

        .kpi-card__icon {
            width: 34px;
            height: 34px;
            border-radius: 12px;
            background: linear-gradient(135deg, #eff6ff, #dbeafe);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--sky);
            margin-bottom: 6px;
        }

        .kpi-card__label {
            font-size: .78rem;
            color: var(--muted);
        }

        .kpi-card__value {
            font-size: 1.4rem;
            font-weight: 800;
            color: var(--text);
            line-height: 1.1;
        }

        .kpi-card__sub {
            font-size: .75rem;
            color: var(--muted);
        }

        .panel {
            background: var(--card);
            border-radius: 18px;
            border: 1px solid var(--border);
            box-shadow: var(--shadow);
            padding: 12px 14px;
            height: 100%;
        }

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

        .section-title small { color: var(--muted); }

        .table-sm th,
        .table-sm td {
            font-size: .78rem;
            vertical-align: middle;
        }

        .badge-soft {
            border-radius: 999px;
            font-size: .7rem;
            padding: 0.15rem 0.45rem;
        }

        .badge-soft-success {
            background: #ecfdf3;
            color: #16a34a;
        }

        .badge-soft-warning {
            background: #fffbeb;
            color: #b45309;
        }

        .badge-soft-info {
            background: #e0f2fe;
            color: #0369a1;
        }

        .badge-soft-neutral {
            background: #e5e7eb;
            color: #374151;
        }

        .form-control-sm, .form-select-sm {
            font-size: .78rem;
        }

        .roles-badge {
            background: #eef2ff;
            color: #4338ca;
        }

        .perm-badge {
            background: #ecfeff;
            color: #0f766e;
        }

        .chips-inline {
            display: flex;
            flex-wrap: wrap;
            gap: 4px;
        }
    </style>

    {{-- HERO --}}
    <div class="hero-security mb-3">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
            <div class="hero-security__title">
                <h1>{{ trans('main_trans.security_dashboard') ?? 'إدارة المستخدمين والأدوار والصلاحيات' }}</h1>
                <p>{{ trans('main_trans.security_dashboard_sub') ?? 'تنظيم الدخول للنظام بطريقة احترافية وآمنة' }}</p>
            </div>
            <div class="text-end">
                <div class="mb-1">
                    <span class="hero-chip">
                        <i class="ri-calendar-line"></i>
                        {{ trans('main_trans.today') ?? 'اليوم' }}: {{ $today->format('Y-m-d') }}
                    </span>
                    <span class="hero-chip">
                        <i class="mdi mdi-shield-check-outline"></i>
                        {{ trans('main_trans.users_with_roles') ?? 'مستخدمين لديهم أدوار' }}:
                        {{ $usersWithRoles }} / {{ $usersTotal }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    {{-- KPIs --}}
    <div class="kpi-grid">
        <div class="kpi-card">
            <div class="kpi-card__icon">
                <i class="mdi mdi-account-multiple-outline"></i>
            </div>
            <div class="kpi-card__label">{{ trans('main_trans.total_users') ?? 'إجمالي المستخدمين' }}</div>
            <div class="d-flex justify-content-between align-items-end">
                <div>
                    <div class="kpi-card__value">{{ $usersTotal }}</div>
                    <div class="kpi-card__sub">
                        {{ trans('main_trans.users_with_roles') ?? 'لديهم أدوار:' }} {{ $usersWithRoles }}
                    </div>
                </div>
            </div>
        </div>

        <div class="kpi-card">
            <div class="kpi-card__icon">
                <i class="mdi mdi-account-key-outline"></i>
            </div>
            <div class="kpi-card__label">{{ trans('main_trans.total_roles') ?? 'عدد الأدوار' }}</div>
            <div class="kpi-card__value">{{ $rolesTotal }}</div>
            <div class="kpi-card__sub">
                {{ trans('main_trans.roles_hint') ?? 'يمكنك تعريف أدوار متعددة حسب الوظيفة' }}
            </div>
        </div>

        <div class="kpi-card">
            <div class="kpi-card__icon">
                <i class="mdi mdi-lock-check-outline"></i>
            </div>
            <div class="kpi-card__label">{{ trans('main_trans.total_permissions') ?? 'عدد الصلاحيات' }}</div>
            <div class="kpi-card__value">{{ $permsTotal }}</div>
            <div class="kpi-card__sub">
                {{ trans('main_trans.permissions_hint') ?? 'الصلاحيات مرتبطة بالأدوار والموديولات' }}
            </div>
        </div>
    </div>

    {{-- 3 Columns: Users / Roles / Permissions --}}
    <div class="row g-3">

        {{-- 1) Users & roles --}}
        <div class="col-xl-5">
            <div class="panel">
                <div class="section-title">
                    <h5><i class="mdi mdi-account-lock-outline me-1"></i>{{ trans('main_trans.users_roles') ?? 'المستخدمون والأدوار' }}</h5>
                    <small>{{ trans('main_trans.users_roles_sub') ?? 'ربط كل مستخدم بالأدوار المناسبة' }}</small>
                </div>

                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>{{ trans('main_trans.user_name') ?? 'المستخدم' }}</th>
                                <th>{{ trans('main_trans.roles') ?? 'الأدوار' }}</th>
                                <th class="text-end">{{ trans('main_trans.actions') ?? 'إجراءات' }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($users as $user)
                                <tr>
                                    <td>{{ $user->id }}</td>
                                    <td>
                                        <div class="fw-semibold">{{ $user->name }}</div>
                                        <div class="text-muted small">{{ $user->email }}</div>
                                    </td>
                                    <td>
                                        @if($user->roles->count())
                                            <div class="chips-inline">
                                                @foreach($user->roles as $r)
                                                    <span class="badge-soft roles-badge">
                                                        {{ $r->name }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        @else
                                            <span class="badge-soft badge-soft-neutral">
                                                {{ trans('main_trans.no_roles') ?? 'لا توجد أدوار' }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <button class="btn btn-sm btn-outline-secondary"
                                                type="button"
                                                data-bs-toggle="collapse"
                                                data-bs-target="#user-roles-{{ $user->id }}">
                                            <i class="mdi mdi-pencil-outline"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr class="collapse" id="user-roles-{{ $user->id }}">
                                    <td colspan="4">
                                        <form method="POST"
                                              action="{{ route('security.users.syncRoles', $user->id) }}"
                                              class="row g-2 align-items-center">
                                            @csrf
                                            <div class="col-9">
                                                <select name="roles[]"
                                                        class="form-select form-select-sm"
                                                        multiple>
                                                    @foreach($roles as $role)
                                                        <option value="{{ $role->name }}"
                                                            {{ $user->roles->contains('id', $role->id) ? 'selected' : '' }}>
                                                            {{ $role->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <small class="text-muted d-block mt-1">
                                                    {{ trans('main_trans.hold_ctrl_multi') ?? 'يمكنك اختيار أكثر من دور (Ctrl + Click)' }}
                                                </small>
                                            </div>
                                            <div class="col-3 text-end">
                                                <button type="submit"
                                                        class="btn btn-success btn-sm rounded-pill px-3 shadow-sm">
                                                    <i class="mdi mdi-content-save-outline me-1"></i>
                                                    {{ trans('main_trans.save') ?? 'حفظ' }}
                                                </button>
                                            </div>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted">
                                        {{ trans('main_trans.no_users_found') ?? 'لا توجد مستخدمين' }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- 2) Roles & permissions --}}
        <div class="col-xl-4">
            <div class="panel mb-3">
                <div class="section-title">
                    <h5><i class="mdi mdi-account-key-outline me-1"></i>{{ trans('main_trans.roles') ?? 'الأدوار' }}</h5>
                    <small>{{ trans('main_trans.roles_list_sub') ?? 'أنشئ أدوار وربطها بالصلاحيات' }}</small>
                </div>
                <div class="table-responsive" style="max-height: 260px; overflow:auto;">
                    <table class="table table-sm mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>{{ trans('main_trans.role_name') ?? 'اسم الدور' }}</th>
                                <th>{{ trans('main_trans.permissions') ?? 'الصلاحيات' }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($roles as $role)
                                <tr>
                                    <td>{{ $role->id }}</td>
                                    <td>
                                        <strong>{{ $role->name }}</strong>
                                        <div class="text-muted small">{{ $role->guard_name }}</div>
                                    </td>
                                    <td>
                                        @if($role->permissions->count())
                                            <span class="badge-soft perm-badge">
                                                {{ $role->permissions->count() }} {{ trans('main_trans.permissions') ?? 'صلاحية' }}
                                            </span>
                                        @else
                                            <span class="badge-soft badge-soft-neutral">
                                                {{ trans('main_trans.no_permissions') ?? 'لا توجد صلاحيات' }}
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="3">
                                        <form method="POST"
                                              action="{{ route('security.roles.syncPermissions', $role->id) }}"
                                              class="row g-1 align-items-center">
                                            @csrf
                                            <div class="col-9">
                                                <select name="permissions[]"
                                                        class="form-select form-select-sm"
                                                        multiple size="4">
                                                    @foreach($permissions as $perm)
                                                        <option value="{{ $perm->name }}"
                                                            {{ $role->permissions->contains('id', $perm->id) ? 'selected' : '' }}>
                                                            {{ $perm->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-3 text-end">
                                                <button type="submit"
                                                        class="btn btn-success btn-sm rounded-pill px-3 shadow-sm">
                                                    <i class="mdi mdi-content-save-outline me-1"></i>
                                                    {{ trans('main_trans.save') ?? 'حفظ' }}
                                                </button>
                                            </div>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted">
                                        {{ trans('main_trans.no_roles_found') ?? 'لا توجد أدوار' }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- إنشاء دور جديد --}}
            <div class="panel">
                <div class="section-title">
                    <h5><i class="mdi mdi-plus-circle-outline me-1"></i>{{ trans('main_trans.create_role') ?? 'إنشاء دور جديد' }}</h5>
                    <small>{{ trans('main_trans.create_role_sub') ?? 'مثال: cashier, inventory_manager, admin' }}</small>
                </div>
                <form method="POST" action="{{ route('security.roles.store') }}">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label small">{{ trans('main_trans.role_name') ?? 'اسم الدور' }}</label>
                        <input type="text" name="name"
                               class="form-control form-control-sm"
                               placeholder="{{ trans('main_trans.role_name_ph') ?? 'مثال: pos_cashier' }}"
                               value="{{ old('name') }}">
                    </div>
                    <button type="submit" class="btn btn-success btn-sm rounded-pill px-3 shadow-sm">
                        <i class="mdi mdi-content-save-outline me-1"></i>
                        {{ trans('main_trans.save') ?? 'حفظ' }}
                    </button>
                </form>
            </div>
        </div>

        {{-- 3) Permissions --}}
        <div class="col-xl-3">
            <div class="panel mb-3">
                <div class="section-title">
                    <h5><i class="mdi mdi-lock-check-outline me-1"></i>{{ trans('main_trans.permissions') ?? 'الصلاحيات' }}</h5>
                    <small>{{ trans('main_trans.permissions_list_sub') ?? 'قائمة الصلاحيات المتاحة في النظام' }}</small>
                </div>
                <div class="table-responsive" style="max-height: 260px; overflow:auto;">
                    <table class="table table-sm mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>{{ trans('main_trans.permission_name') ?? 'الصلاحية' }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($permissions as $perm)
                                <tr>
                                    <td>{{ $perm->id }}</td>
                                    <td>{{ $perm->name }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="text-center text-muted">
                                        {{ trans('main_trans.no_permissions_found') ?? 'لا توجد صلاحيات' }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- إنشاء صلاحية جديدة --}}
            <div class="panel">
                <div class="section-title">
                    <h5><i class="mdi mdi-plus-circle-outline me-1"></i>{{ trans('main_trans.create_permission') ?? 'إنشاء صلاحية جديدة' }}</h5>
                    <small>{{ trans('main_trans.create_permission_sub') ?? 'مثال: pos.sales.view, inventory.warehouses.manage' }}</small>
                </div>
                <form method="POST" action="{{ route('security.permissions.store') }}">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label small">{{ trans('main_trans.permission_name') ?? 'اسم الصلاحية' }}</label>
                        <input type="text" name="name"
                               class="form-control form-control-sm"
                               placeholder="{{ trans('main_trans.permission_name_ph') ?? 'مثال: pos.sales.view' }}"
                               value="{{ old('name') }}">
                    </div>
                    <button type="submit" class="btn btn-success btn-sm rounded-pill px-3 shadow-sm">
                        <i class="mdi mdi-content-save-outline me-1"></i>
                        {{ trans('main_trans.save') ?? 'حفظ' }}
                    </button>
                </form>
            </div>
        </div>

    </div>
</div>
@endsection
