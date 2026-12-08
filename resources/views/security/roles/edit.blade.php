@extends('layouts.master')

@section('title', trans_or('security.role_edit_title', 'تعديل دور'))

@section('content')
<div class="container-fluid px-3" dir="rtl">

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-2 small">
            <i class="ri-error-warning-line me-1"></i>
            <strong>{{ trans_or('security.form_errors_title', 'يوجد أخطاء في الإدخال') }}</strong>
            <ul class="mb-0 mt-1 small">
                @foreach ($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <style>
        .security-form-card {
            background:#fff;
            border-radius:18px;
            border:1px solid #e5e7f0;
            box-shadow:0 8px 20px rgba(15,23,42,.06);
            padding:14px 16px;
            margin:auto;
        }
        .security-form-header {
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:12px;
        }
        .security-form-header h1 {
            font-size:1.05rem;
            font-weight:800;
            margin:0;
        }
        .security-form-header p {
            font-size:.82rem;
            margin:3px 0 0;
            color:#6b7280;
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

    <div class="security-form-card">
        <div class="security-form-header">
            <div>
                <h1>{{ trans_or('security.role_edit_title', 'تعديل دور') }}</h1>
                <p>{{ trans_or('security.role_edit_subtitle', 'تحديث اسم الدور والصلاحيات المرتبطة به.') }}</p>
            </div>
            <a href="{{ route('security.roles.index') }}"
               class="btn btn-light btn-sm rounded-pill px-3">
                <i class="ri-arrow-go-back-line me-1"></i>{{ trans_or('security.btn_back_to_roles', 'رجوع للأدوار') }}
            </a>
        </div>

        <form action="{{ route('security.roles.update', $role->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold small">{{ trans_or('security.col_role_name', 'اسم الدور') }}</label>
                    <input type="text" name="name" value="{{ old('name', $role->name) }}"
                           class="form-control form-control-sm" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold small">{{ trans_or('security.col_guard_name', 'الحارس (guard)') }}</label>
                    <input type="text" value="{{ $role->guard_name }}" class="form-control form-control-sm" disabled>
                    <div class="small text-muted mt-1">
                        {{ trans_or('security.guard_edit_hint', 'لا يُنصح بتغيير الحارس بعد الإنشاء.') }}
                    </div>
                </div>
            </div>

            <hr class="my-2">

            <div class="mb-2">
                <label class="form-label fw-semibold small d-block mb-1">
                    <i class="ri-key-2-line me-1"></i>{{ trans_or('security.role_permissions_label', 'الصلاحيات المرتبطة بالدور') }}
                </label>

                @php
                    $rolePerms = $role->permissions->pluck('name')->toArray();
                @endphp

                @if($permissions->isEmpty())
                    <div class="small text-muted">
                        {{ trans_or('security.role_permissions_empty', 'لا توجد صلاحيات بعد.') }}
                    </div>
                @else
                    <div class="row g-2">
                        @foreach($permissions as $perm)
                            <div class="col-md-3 col-6">
                                <div class="form-check small">
                                    <input class="form-check-input" type="checkbox"
                                           name="permissions[]" id="perm_{{ $perm->id }}" value="{{ $perm->name }}"
                                           @checked(in_array($perm->name, old('permissions',$rolePerms)))>
                                    <label class="form-check-label" for="perm_{{ $perm->id }}">
                                        <span class="chip-perm">
                                            <i class="ri-key-line"></i><span title="{{ $perm->name }}">{{ permission_label($perm->name) }}</span>
                                        </span>
                                    </label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="d-flex justify-content-end mt-3">
                <button type="submit" class="btn btn-success rounded-pill px-4 shadow-sm">
                    <i class="ri-save-3-line me-1"></i>{{ trans_or('security.btn_update_role', 'تحديث الدور') }}
                </button>
            </div>
        </form>
    </div>

</div>

@endsection
