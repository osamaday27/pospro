@extends('layouts.master')

@section('title', trans_or('security.role_show_title', 'تفاصيل الدور'))

@section('content')
<div class="container-fluid px-3" dir="rtl">

    <style>
        .security-show-card {
            background:#fff;
            border-radius:18px;
            border:1px solid #e5e7f0;
            box-shadow:0 8px 20px rgba(15,23,42,.06);
            padding:14px 16px;
            margin:auto;
        }
        .security-show-header {
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:12px;
        }
        .security-show-header h1 {
            font-size:1.05rem;
            font-weight:800;
            margin:0;
        }
        .label-muted {
            font-size:.8rem;
            color:#6b7280;
        }
        .badge-role {
            display:inline-flex;
            align-items:center;
            gap:5px;
            padding:.15rem .55rem;
            border-radius:999px;
            background:#eff6ff;
            color:#1d4ed8;
            font-size:.73rem;
            margin:2px;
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
    </style>

    <div class="security-show-card">
        <div class="security-show-header">
            <div>
                <h1>{{ trans_or('security.role_show_title', 'تفاصيل الدور') }}</h1>
                <span class="label-muted">
                    {{ role_label($role->name) }} — guard: {{ $role->guard_name }}
                </span>
            </div>
            <div class="d-flex gap-2">
                @can('security.roles.manage')
                <a href="{{ route('security.roles.edit',$role->id) }}"
                   class="btn btn-sm btn-soft-secondary rounded-pill px-3">
                    <i class="ri-pencil-line me-1"></i>{{ trans_or('security.btn_edit_role', 'تعديل') }}
                </a>
                @endcan
                <a href="{{ route('security.roles.index') }}"
                   class="btn btn-sm btn-light rounded-pill px-3">
                    <i class="ri-arrow-go-back-line me-1"></i>{{ trans_or('security.btn_back_to_roles', 'رجوع') }}
                </a>
            </div>
        </div>

        <div class="mb-3">
            <div class="label-muted mb-1">{{ trans_or('security.role_show_users', 'المستخدمون المرتبطون بالدور') }}</div>
            @if($role->users->isEmpty())
                <span class="text-muted small">
                    {{ trans_or('security.role_show_users_empty', 'لا يوجد مستخدمين مرتبطين بهذا الدور.') }}
                </span>
            @else
                @foreach($role->users as $u)
                    <span class="badge-role">
                        <i class="ri-account-circle-line"></i>{{ $u->name }} ({{ $u->email }})
                    </span>
                @endforeach
            @endif
        </div>

        <div class="mb-2 mt-3">
            <div class="label-muted mb-1">
                <i class="ri-key-2-line me-1"></i>{{ trans_or('security.role_show_permissions', 'الصلاحيات المرتبطة بالدور') }}
            </div>
            @if($role->permissions->isEmpty())
                <span class="text-muted small">
                    {{ trans_or('security.role_permissions_empty', 'لا توجد صلاحيات مرتبطة بهذا الدور.') }}
                </span>
            @else
                @foreach($role->permissions as $perm)
                    <span class="chip-perm">
                        <i class="ri-key-line"></i><span title="{{ $perm->name }}">{{ permission_label($perm->name) }}</span>
                    </span>
                @endforeach
            @endif
        </div>
    </div>

</div>

@endsection
