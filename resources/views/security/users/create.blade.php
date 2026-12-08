@extends('layouts.master')

@section('title', trans_or('security.user_create_title', 'إضافة مستخدم جديد'))

@section('content')
<div class="container-fluid px-3" dir="rtl">
@can('security.users.manage')
    {{-- Errors --}}
    @if (session()->has('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-2 small">
            <i class="ri-error-warning-line me-1"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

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
            padding:18px 18px 14px;
            margin:auto;
            max-width:1100px;
        }
        .security-form-header {
            display:flex;
            justify-content:space-between;
            align-items:flex-start;
            margin-bottom:14px;
            gap:12px;
        }
        .security-form-header h1 {
            font-size:1.1rem;
            font-weight:800;
            margin:0;
        }
        .security-form-header p {
            font-size:.82rem;
            margin:3px 0 0;
            color:#6b7280;
        }
        .badge-role {
            display:inline-flex;
            align-items:center;
            gap:5px;
            padding:.18rem .6rem;
            border-radius:999px;
            background:#eff6ff;
            color:#1d4ed8;
            font-size:.73rem;
            margin:2px 2px;
        }
    </style>

    <div class="security-form-card">
        <div class="security-form-header">
            <div>
                <h1>{{ trans_or('security.user_create_title', 'إضافة مستخدم جديد') }}</h1>
                <p>{{ trans_or('security.user_create_subtitle', 'قم بإدخال بيانات المستخدم وربطه بالأدوار المناسبة.') }}</p>
            </div>
            <a href="{{ route('security.users.index') }}" class="btn btn-light btn-sm rounded-pill px-3">
                <i class="ri-arrow-go-back-line me-1"></i>{{ trans_or('security.btn_back_to_users', 'رجوع للمستخدمين') }}
            </a>
        </div>

        <form action="{{ route('security.users.store') }}" method="POST">
            @csrf

            <div class="row g-3 mb-2">
                <div class="col-md-4">
                    <label class="form-label fw-semibold small">
                        {{ trans_or('security.col_user_name', 'الاسم') }}
                    </label>
                    <input type="text"
                           name="name"
                           value="{{ old('name') }}"
                           class="form-control form-control-sm"
                           required>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold small">
                        {{ trans_or('security.col_user_email', 'البريد الإلكتروني') }}
                    </label>
                    <input type="email"
                           name="email"
                           value="{{ old('email') }}"
                           class="form-control form-control-sm"
                           required>
                </div>

                @if(!empty($hasStatusColumn) && $hasStatusColumn)
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small">
                            {{ trans_or('security.col_user_status', 'حالة الحساب') }}
                        </label>
                        <select name="status" class="form-select form-select-sm">
                            <option value="active"   @selected(old('status','active')==='active')>
                                {{ trans_or('security.status_active', 'فعال') }}
                            </option>
                            <option value="inactive" @selected(old('status')==='inactive')>
                                {{ trans_or('security.status_inactive', 'غير فعال') }}
                            </option>
                            <option value="blocked"  @selected(old('status')==='blocked')>
                                {{ trans_or('security.status_blocked', 'محجوب') }}
                            </option>
                            <option value="locked"   @selected(old('status')==='locked')>
                                {{ trans_or('security.status_locked', 'مغلق مؤقتاً') }}
                            </option>
                        </select>
                    </div>
                @endif
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold small">
                        {{ trans_or('security.col_user_password', 'كلمة المرور') }}
                    </label>
                    <input type="password"
                           name="password"
                           class="form-control form-control-sm"
                           required>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold small">
                        {{ trans_or('security.col_user_password_confirmation', 'تأكيد كلمة المرور') }}
                    </label>
                    <input type="password"
                           name="password_confirmation"
                           class="form-control form-control-sm"
                           required>
                </div>
            </div>

            <hr class="my-3">

            {{-- الأدوار --}}
            <div class="mb-2">
                <label class="form-label fw-semibold small d-block mb-1">
                    <i class="ri-shield-user-line me-1"></i>
                    {{ trans_or('security.user_roles_label', 'الأدوار الممنوحة') }}
                </label>

                <div class="row g-2">
                    @foreach($roles as $role)
                        <div class="col-md-3 col-6">
                            <div class="form-check small">
                                <input class="form-check-input"
                                       type="checkbox"
                                       name="roles[]"
                                       id="role_{{ $role->id }}"
                                       value="{{ $role->name }}"
                                       @checked(in_array($role->name, old('roles', [])))>
                                <label class="form-check-label" for="role_{{ $role->id }}">
                                    <span class="badge-role">
                                        <i class="ri-shield-check-line"></i>{{ role_label($role->name) }}
                                    </span>
                                </label>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if($roles->isEmpty())
                    <div class="small text-muted mt-1">
                        {{ trans_or('security.user_roles_empty', 'لا توجد أدوار بعد. قم بإنشائها من شاشة إدارة الأدوار.') }}
                    </div>
                @endif
            </div>

            <div class="d-flex justify-content-end mt-3">
                <button type="submit" class="btn btn-success rounded-pill px-4 shadow-sm">
                    <i class="ri-save-3-line me-1"></i>
                    {{ trans_or('security.btn_save_user', 'حفظ المستخدم') }}
                </button>
            </div>
        </form>
    </div>
@endcan
</div>
@endsection
