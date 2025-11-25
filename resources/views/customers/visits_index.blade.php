@extends('layouts.master')

@section('title', 'جدول زيارات العميل')

@section('content')
<div class="container-fluid" dir="rtl">

    <style>
        .visits-hero {
            border-radius: 1.25rem;
            overflow: hidden;
        }
        .visits-hero-bg {
            position: relative;
            background: linear-gradient(135deg, #0d6efd, #1a5490);
            color: #fff;
        }
        .visits-hero-bg::before,
        .visits-hero-bg::after {
            content: "";
            position: absolute;
            border-radius: 50%;
            opacity: .16;
            pointer-events: none;
        }
        .visits-hero-bg::before {
            width: 220px;
            height: 220px;
            background: #fff;
            top: -70px;
            right: -60px;
        }
        .visits-hero-bg::after {
            width: 200px;
            height: 200px;
            background: #0dcaf0;
            bottom: -80px;
            left: -40px;
        }
        .visits-hero-title {
            font-weight: 800;
            letter-spacing: .03em;
        }
        .visits-chip {
            background: rgba(255, 255, 255, .12);
            border-radius: 999px;
            padding: .3rem .9rem;
            font-size: .8rem;
            border: 1px solid rgba(255, 255, 255, .3);
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            backdrop-filter: blur(4px);
        }
        .metric-card {
            border-radius: 1rem;
            border: 1px solid rgba(15, 23, 42, .06);
            background: #fff;
            box-shadow: 0 10px 25px rgba(15, 23, 42, .07);
        }
        .metric-card .label {
            font-size: .8rem;
            color: #6b7280;
        }
        .metric-card .value {
            font-size: 1.2rem;
            font-weight: 800;
        }
        .visits-table thead th {
            background: #f8fafc;
            font-size: .85rem;
            color: #6b7280;
            border-bottom: 1px solid #e5e7eb;
        }
        .visits-table tbody td {
            vertical-align: middle;
            font-size: .9rem;
        }
        .visit-time-badge {
            display: inline-flex;
            align-items: center;
            gap: .25rem;
            border-radius: 999px;
            background: #eff6ff;
            color: #1d4ed8;
            padding: .15rem .6rem;
            font-size: .8rem;
        }
        .visit-desc {
            max-width: 100%;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
    </style>

    {{-- ✅ هيدر علوي + زر رجوع --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold mb-0">
            <i class="mdi mdi-calendar-clock-outline me-2"></i>
            جدول زيارات العميل
        </h4>

        <a href="{{ route('customers.index') }}" class="btn btn-outline-secondary rounded-pill px-4 shadow-sm">
            <i class="mdi mdi-arrow-right"></i> رجوع لقائمة العملاء
        </a>
    </div>

    {{-- 🎯 هيدر ملون ببيانات أساسية + لمحة عن الزيارات --}}
    <div class="card border-0 shadow-lg visits-hero mb-4">
        <div class="card-body visits-hero-bg p-3 p-md-4">
            <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3">

                @php
                    $loc = app()->getLocale();
                    $nm  = is_array($customer->name)
                        ? ($customer->name[$loc] ?? ($customer->name['ar'] ?? $customer->name['en'] ?? ''))
                        : $customer->name;

                    $totalVisits = $visits->count();
                    $firstVisit  = $visits->sortBy('visit_at')->first();
                    $lastVisit   = $visits->sortByDesc('visit_at')->first();
                @endphp

                <div class="d-flex align-items-start gap-3">
                   
                    <div>
                        <div class="small mb-1 opacity-75">بيانات العميل</div>
                        <h3 class="mb-1 visits-hero-title text-white">
                            {{ $nm }}
                        </h3>
                        <div class="small mb-2">
                            <span class="me-3">
                                <i class="mdi mdi-pound me-1"></i> كود: <strong>{{ $customer->code ?? '-' }}</strong>
                            </span>
                            <span>
                                <i class="mdi mdi-phone-outline me-1"></i> {{ $customer->phone ?? '—' }}
                            </span>
                        </div>

                        <div class="d-flex flex-wrap gap-2 mt-2">
                            <span class="visits-chip">
                                <i class="mdi mdi-counter"></i>
                                إجمالي الزيارات: <strong >{{ $totalVisits }}</strong>
                            </span>

                            @if($firstVisit)
                                <span class="visits-chip">
                                    <i class="mdi mdi-clock-start"></i>
                                    أول زيارة: {{ optional($firstVisit->visit_at)->format('Y-m-d') }}
                                </span>
                            @endif

                            @if($lastVisit)
                                <span class="visits-chip">
                                    <i class="mdi mdi-history"></i>
                                    آخر زيارة: {{ optional($lastVisit->visit_at)->format('Y-m-d H:i') }}
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- حالة العميل --}}
                <div class="text-end">
                    <div class="small mb-1 opacity-75">حالة العميل</div>
                    <span class="badge rounded-pill
                        {{ $customer->status === 'active' ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }}">
                        {{ __('pos.status_'.$customer->status) ?? $customer->status }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    {{-- 🧮 كروت سريعة (اختيارية لكن شكلها احترافي) --}}
    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="metric-card p-3 d-flex justify-content-between align-items-center">
                <div>
                    <div class="label">إجمالي الزيارات</div>
                    <div class="value">{{ $totalVisits }}</div>
                </div>
                <i class="mdi mdi-calendar-multiple-check fs-2 text-primary opacity-75"></i>
            </div>
        </div>
        <div class="col-md-4">
            <div class="metric-card p-3 d-flex justify-content-between align-items-center">
                <div>
                    <div class="label">أحدث زيارة</div>
                    <div class="value">
                        @if($lastVisit && $lastVisit->visit_at)
                            {{ $lastVisit->visit_at->format('Y-m-d') }}
                        @else
                            —
                        @endif
                    </div>
                </div>
                <i class="mdi mdi-clock-outline fs-2 text-secondary opacity-75"></i>
            </div>
        </div>
        <div class="col-md-4">
            <div class="metric-card p-3 d-flex justify-content-between align-items-center">
                <div>
                    <div class="label">آخر تحديث</div>
                    <div class="value">{{ now()->format('Y-m-d H:i') }}</div>
                </div>
                <i class="mdi mdi-refresh-auto fs-2 text-info opacity-75"></i>
            </div>
        </div>
    </div>

    {{-- 📅 جدول الزيارات (بناءً على الجدول الجديد: اسم العميل – ميعاد – وصف) --}}
    <div class="card border-0 shadow-lg rounded-4">
        <div class="card-header bg-gradient bg-primary text-white rounded-top-4 py-2">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="mdi mdi-table-clock me-2"></i>
                    جدول الزيارات
                </h5>
                <span class="badge bg-light text-secondary">
                    إجمالي الزيارات: {{ $totalVisits }}
                </span>
            </div>
        </div>
        <div class="card-body">

            @if($visits->isEmpty())
                <div class="text-center text-muted py-4">
                    لا توجد زيارات مسجلة لهذا العميل حتى الآن.
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-bordered align-middle mb-0 visits-table">
                        <thead>
                            <tr>
                                <th style="width: 220px">اسم العميل</th>
                                <th style="width: 200px">ميعاد الزيارة</th>
                                <th>وصف الزيارة</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($visits as $v)
                                <tr>
                                    <td>
                                        <div class="fw-semibold">
                                            {{ $v->customer_name ?? $nm }}
                                        </div>
                                    </td>

                                    <td>
                                        @if($v->visit_at)
                                            <div class="visit-time-badge">
                                                <i class="mdi mdi-clock-outline"></i>
                                                {{ $v->visit_at->format('Y-m-d H:i') }}
                                            </div>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>

                                    <td>
                                        <span class="visit-desc" title="{{ $v->description }}">
                                            {{ $v->description ?? '—' }}
                                        </span>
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
@endsection
