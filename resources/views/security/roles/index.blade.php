@extends('layouts.master')

@section('title', trans_or('security.roles_index_title', 'إعداد الأدوار والصلاحيات'))

@section('content')
@can('security.roles.view')
<div class="container-fluid px-3" dir="rtl">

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

    <style>
        .security-header {
            display:flex;
            justify-content:space-between;
            align-items:flex-start;
            gap:10px;
            margin-bottom:14px;
        }
        .security-header-title h1 {
            font-size:1.2rem;
            font-weight:800;
            margin:0;
        }
        .security-header-title p {
            font-size:.85rem;
            margin:4px 0 0;
            color:#6b7280;
        }
        .security-chip {
            display:inline-flex;
            align-items:center;
            gap:6px;
            padding:0.25rem 0.7rem;
            border-radius:999px;
            background:#f3f4f6;
            border:1px solid #e5e7eb;
            font-size:.78rem;
        }
        .security-panel {
            background:#fff;
            border-radius:18px;
            border:1px solid #e5e7f0;
            box-shadow:0 8px 20px rgba(15,23,42,.04);
            padding:12px 14px;
        }
        .table-sm th,
        .table-sm td {
            font-size:.78rem;
            vertical-align:middle;
        }
        .badge-soft {
            border-radius:999px;
            font-size:.7rem;
            padding:0.15rem 0.5rem;
        }
        .badge-soft-info {background:#e0f2fe;color:#0369a1;}
        .badge-soft-success {background:#ecfdf3;color:#16a34a;}
    </style>

    <div class="security-header">
        <div class="security-header-title">
            <h1>{{ trans_or('security.roles_index_title', 'إعداد الأدوار والصلاحيات') }}</h1>
            <p>{{ trans_or('security.roles_index_subtitle', 'قم بتعريف الأدوار وربط الصلاحيات بها لضبط وصول المستخدمين.') }}</p>
        </div>
        <div class="text-end">
            <div class="mb-1">
                <span class="security-chip me-1">
                    <i class="ri-shield-user-line"></i>
                    {{ trans_or('security.roles_count_label', 'عدد الأدوار') }}: {{ $roles->count() }}
                </span>
            </div>
            @can('security.roles.manage')
            <a href="{{ route('security.roles.create') }}"
               class="btn btn-success rounded-pill px-4 shadow-sm">
                <i class="ri-shield-star-line me-1"></i>{{ trans_or('security.btn_add_role', 'إضافة دور') }}
            </a>
            @endcan
        </div>
    </div>

    <div class="security-panel">
        <div class="table-responsive">
            <table class="table table-sm align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width:5%;">#</th>
                        <th style="width:30%;">{{ trans_or('security.col_role_name', 'اسم الدور') }}</th>
                        <th style="width:15%;" class="text-center">{{ trans_or('security.col_users_count', 'المستخدمون') }}</th>
                        <th style="width:15%;" class="text-center">{{ trans_or('security.col_perms_count', 'الصلاحيات') }}</th>
                        <th class="text-end" style="width:25%;">{{ trans_or('security.col_actions', 'إجراءات') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($roles as $role)
                        <tr>
                            <td>{{ $role->id }}</td>
                            <td>
                                <div class="fw-semibold">{{ $role->name }}</div>
                                <div class="small text-muted">
                                    guard: {{ $role->guard_name }}
                                </div>
                            </td>
                            <td class="text-center">
                                <span class="badge-soft badge-soft-info">
                                    <i class="ri-account-circle-line me-1"></i>{{ $role->users_count }}
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="badge-soft badge-soft-success">
                                    <i class="ri-key-2-line me-1"></i>{{ $role->permissions_count }}
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('security.roles.show', $role->id) }}"
                                   class="btn btn-sm btn-soft-primary me-1">
                                    <i class="ri-eye-line"></i>
                                </a>
                                @can('security.roles.manage')
                                <a href="{{ route('security.roles.edit', $role->id) }}"
                                   class="btn btn-sm btn-soft-secondary me-1">
                                    <i class="ri-pencil-line"></i>
                                </a>
                                <form action="{{ route('security.roles.destroy',$role->id) }}"
                                      method="POST" class="d-inline-block"
                                      onsubmit="return confirm('{{ trans_or('security.confirm_delete_role', 'هل أنت متأكد من حذف هذا الدور؟') }}')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-soft-danger">
                                        <i class="ri-delete-bin-line"></i>
                                    </button>
                                </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">
                                {{ trans_or('security.roles_index_empty', 'لا توجد أدوار بعد.') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endcan
@endsection
