@extends('layouts.master')

@section('title', trans_or('security.user_show_title', 'تفاصيل المستخدم'))

@section('content')
<div style="direction: rtl;">
@can('security.users.manage')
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
        .value-strong {
            font-size:.9rem;
            font-weight:700;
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
        .badge-soft {
            border-radius:999px;
            font-size:.7rem;
            padding:0.15rem 0.5rem;
        }
        .badge-soft-success {background:#ecfdf3;color:#16a34a;}
        .badge-soft-warning {background:#fffbeb;color:#b45309;}
        .badge-soft-danger  {background:#fef2f2;color:#b91c1c;}
    </style>

    <div class="security-show-card">
        <div class="security-show-header">
            <div>
                <h1>{{ trans_or('security.user_show_title', 'تفاصيل المستخدم') }}</h1>
                <span class="label-muted">{{ $user->email }}</span>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('security.users.edit',$user->id) }}"
                   class="btn btn-sm btn-soft-secondary rounded-pill px-3">
                    <i class="ri-pencil-line me-1"></i>{{ trans_or('security.btn_edit_user', 'تعديل') }}
                </a>
                <a href="{{ route('security.users.index') }}"
                   class="btn btn-sm btn-light rounded-pill px-3">
                    <i class="ri-arrow-go-back-line me-1"></i>{{ trans_or('security.btn_back_to_users', 'رجوع') }}
                </a>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <div class="label-muted">{{ trans_or('security.col_user_name', 'الاسم') }}</div>
                <div class="value-strong">{{ $user->name }}</div>
            </div>
            <div class="col-md-4">
                <div class="label-muted">{{ trans_or('security.col_user_email', 'البريد الإلكتروني') }}</div>
                <div class="value-strong">{{ $user->email }}</div>
            </div>
            @if(\Schema::hasColumn('users','status'))
                <div class="col-md-4">
                    <div class="label-muted">{{ trans_or('security.col_user_status', 'الحالة') }}</div>
                    @php
                        $status = $user->status;
                        switch ($status) {
                            case 'active':
                                $cls='badge-soft-success'; $txt=trans_or('security.status_active', 'فعال'); break;
                            case 'inactive':
                                $cls='badge-soft-warning'; $txt=trans_or('security.status_inactive', 'غير فعال'); break;
                            case 'blocked':
                                $cls='badge-soft-danger';  $txt=trans_or('security.status_blocked', 'محجوب'); break;
                            case 'locked':
                                $cls='badge-soft-danger';  $txt=trans_or('security.status_locked', 'مغلق مؤقتاً'); break;
                            default:
                                $cls='badge-soft-warning'; $txt=$status ?: trans_or('security.status_unknown', 'غير معروف');
                        }
                    @endphp
                    <span class="badge-soft {{ $cls }}">{{ $txt }}</span>
                </div>
            @endif
        </div>

        <hr>

        <div class="mb-2">
            <div class="label-muted mb-1">
                <i class="ri-shield-user-line me-1"></i>{{ trans_or('security.user_show_roles', 'الأدوار') }}
            </div>
            @if($user->roles->isEmpty())
                <span class="text-muted small">{{ trans_or('security.no_roles', 'لا يوجد دور للمستخدم.') }}</span>
            @else
                @foreach($user->roles as $role)
                    <span class="badge-role">
                        <i class="ri-shield-check-line"></i>{{ role_label($role->name) }}
                    </span>
                @endforeach
            @endif
        </div>

        <div class="mb-2 mt-3">
            <div class="label-muted mb-1">
                <i class="ri-key-2-line me-1"></i>{{ trans_or('security.user_show_permissions', 'الصلاحيات المباشرة') }}
            </div>
            @if($user->permissions->isEmpty())
                <span class="text-muted small">{{ trans_or('security.no_direct_permissions', 'لا توجد صلاحيات مباشرة (يرث من الأدوار فقط).') }}</span>
            @else
                @foreach($user->permissions as $perm)
                    <span class="chip-perm">
                        <i class="ri-key-line"></i><span title="{{ $perm->name }}">{{ permission_label($perm->name) }}</span>
                    </span>
                @endforeach
            @endif
        </div>
    </div>
@endcan
</div>
@endsection
