@extends('layouts.master')

@section('title', trans_or('security.users_index_title', 'إدارة المستخدمين'))

@section('content')
@can('security.users.view')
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

    @php
        $roles  = $roles ?? collect();
        $users  = $users ?? collect();
        $total  = $users->count();
        $active = \Schema::hasColumn('users','status')
            ? $users->where('status','active')->count()
            : $total;
    @endphp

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
        .security-header-actions .btn {
            border-radius:999px;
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
        .role-pill {
            display:inline-flex;
            align-items:center;
            gap:4px;
            padding:.15rem .55rem;
            border-radius:999px;
            background:#eff6ff;
            color:#1d4ed8;
            font-size:.72rem;
            margin:1px 0;
        }
        .badge-soft {
            border-radius:999px;
            font-size:.7rem;
            padding:0.15rem 0.5rem;
        }
        .badge-soft-success { background:#ecfdf3; color:#16a34a;}
        .badge-soft-warning { background:#fffbeb; color:#b45309;}
        .badge-soft-danger  { background:#fef2f2; color:#b91c1c;}
        .filter-row .form-control,
        .filter-row .form-select {
            height:34px;
            font-size:.8rem;
        }
    </style>

    <div class="security-header">
        <div class="security-header-title">
            <h1>{{ trans_or('security.users_index_title', 'إدارة المستخدمين') }}</h1>
            <p>{{ trans_or('security.users_index_subtitle', 'إنشاء، تعديل، وحذف المستخدمين مع ربط الأدوار والصلاحيات.') }}</p>
        </div>
        <div class="security-header-actions text-end">
            <div class="mb-1">
                <span class="security-chip me-1">
                    <i class="ri-account-circle-line"></i>
                    {{ trans_or('security.users_count_label', 'إجمالي المستخدمين') }}: {{ $total }}
                </span>
                <span class="security-chip">
                    <i class="ri-checkbox-circle-line text-success"></i>
                    {{ trans_or('security.users_active_label', 'الفعّالون') }}: {{ $active }}
                </span>
            </div>
            @can('security.users.manage')
            <a href="{{ route('security.users.create') }}" class="btn btn-success rounded-pill px-4 shadow-sm">
                <i class="ri-user-add-line me-1"></i>{{ trans_or('security.btn_add_user', 'إضافة مستخدم') }}
            </a>
            @endcan
        </div>
    </div>

    {{-- Filters --}}
    <form method="GET" action="{{ route('security.users.index') }}" class="security-panel mb-3">
        <div class="row g-2 align-items-end filter-row">
            <div class="col-md-4">
                <label class="form-label mb-1 small">{{ trans_or('security.filter_search', 'بحث بالاسم/البريد') }}</label>
                <input type="text" name="q" value="{{ request('q') }}" class="form-control"
                       placeholder="{{ trans_or('security.filter_search_ph', 'أدخل جزء من الاسم أو البريد') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label mb-1 small">{{ trans_or('security.filter_role', 'دور المستخدم') }}</label>
                <select name="role" class="form-select">
                    <option value="">{{ trans_or('security.filter_role_any', 'كل الأدوار') }}</option>
                    @foreach($roles as $r)
                        <option value="{{ $r->name }}" @selected(request('role') == $r->name)>
                            {{ $r->name }} ({{ $r->users_count }})
                        </option>
                    @endforeach
                </select>
            </div>
            @if(\Schema::hasColumn('users','status'))
                <div class="col-md-3">
                    <label class="form-label mb-1 small">{{ trans_or('security.filter_status', 'حالة الحساب') }}</label>
                    <select name="status" class="form-select">
                        <option value="">{{ trans_or('security.filter_status_any', 'الكل') }}</option>
                        <option value="active"   @selected(request('status')==='active')>
                            {{ trans_or('security.status_active', 'فعال') }}
                        </option>
                        <option value="inactive" @selected(request('status')==='inactive')>
                            {{ trans_or('security.status_inactive', 'غير فعال') }}
                        </option>
                        <option value="blocked"  @selected(request('status')==='blocked')>
                            {{ trans_or('security.status_blocked', 'محجوب') }}
                        </option>
                        <option value="locked"   @selected(request('status')==='locked')>
                            {{ trans_or('security.status_locked', 'مغلق مؤقتاً') }}
                        </option>
                    </select>
                </div>
            @endif
            <div class="col-md-2 text-end">
                <button type="submit" class="btn btn-primary btn-sm rounded-pill px-3">
                    <i class="ri-search-line me-1"></i>{{ trans_or('security.btn_filter_apply', 'تطبيق') }}
                </button>
                <a href="{{ route('security.users.index') }}" class="btn btn-light btn-sm rounded-pill px-3">
                    <i class="ri-restart-line me-1"></i>{{ trans_or('security.btn_filter_reset', 'إعادة ضبط') }}
                </a>
            </div>
        </div>
    </form>

    {{-- Table --}}
    <div class="security-panel">
        <div class="table-responsive">
            <table class="table table-sm align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width:4%;">#</th>
                        <th style="width:18%;">{{ trans_or('security.col_user_name', 'الاسم') }}</th>
                        <th style="width:20%;">{{ trans_or('security.col_user_email', 'البريد الإلكتروني') }}</th>
                        <th style="width:25%;">{{ trans_or('security.col_user_roles', 'الأدوار') }}</th>
                        @if(\Schema::hasColumn('users','status'))
                            <th style="width:10%;">{{ trans_or('security.col_user_status', 'الحالة') }}</th>
                        @endif
                        <th class="text-end" style="width:18%;">{{ trans_or('security.col_actions', 'إجراءات') }}</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($users as $u)
                    <tr>
                        <td>{{ $u->id }}</td>
                        <td>{{ $u->name }}</td>
                        <td>{{ $u->email }}</td>
                        <td>
                            @if($u->roles->isEmpty())
                                <span class="text-muted small">{{ trans_or('security.no_roles', 'لا يوجد دور') }}</span>
                            @else
                                @foreach($u->roles as $r)
                                    <span class="role-pill">
                                        <i class="ri-shield-user-line"></i> {{ $r->name }}
                                    </span>
                                @endforeach
                            @endif
                        </td>
                        @if(\Schema::hasColumn('users','status'))
                            <td>
                                @php
                                    $status = $u->status;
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
                            </td>
                        @endif
                        <td class="text-end">
                            <a href="{{ route('security.users.show', $u->id) }}"
                               class="btn btn-sm btn-soft-primary me-1">
                                <i class="ri-eye-line"></i>
                            </a>
                            @can('security.users.manage')
                            <a href="{{ route('security.users.edit', $u->id) }}"
                               class="btn btn-sm btn-soft-secondary me-1">
                                <i class="ri-pencil-line"></i>
                            </a>
                            <form action="{{ route('security.users.destroy', $u->id) }}"
                                  method="POST" class="d-inline-block"
                                  onsubmit="return confirm('{{ trans_or('security.confirm_delete_user', 'هل أنت متأكد من حذف هذا المستخدم؟') }}')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-soft-danger">
                                    <i class="ri-delete-bin-line"></i>
                                </button>
                            </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ \Schema::hasColumn('users','status') ? 6 : 5 }}"
                            class="text-center text-muted">
                            {{ trans_or('security.users_index_empty', 'لا توجد مستخدمين بعد.') }}
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($users instanceof \Illuminate\Contracts\Pagination\Paginator)
        <div class="mt-3">{{ $users->links() }}</div>
    @endif

</div>
@endcan
@endsection
