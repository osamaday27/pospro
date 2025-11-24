<?php

namespace App\Http\Controllers\Security;

use App\Http\Controllers\Controller;
use App\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class securitydashboardcontroller extends Controller
{
    public function index()
    {
        // ====== METRICS أساسية ======
        $totalUsers  = User::count();

        // لو عندك عمود status في جدول users هيشتغل الشرط ده، لو مش موجود شيله
        $activeUsers = Schema::hasColumn('users', 'status')
            ? User::where('status', 'active')->count()
            : $totalUsers;

        $lockedUsers = Schema::hasColumn('users', 'status')
            ? User::whereIn('status', ['inactive', 'blocked', 'locked'])->count()
            : 0;

        $rolesTotal       = Role::count();
        $permissionsTotal = Permission::count();

        $adminRole   = Role::where('name', 'admin')->first();
        $adminsCount = $adminRole ? $adminRole->users()->count() : 0;

        // آخر تسجيل دخول (لو عندك عمود last_login_at في users)
        $lastLoginAt = null;
        if (Schema::hasColumn('users', 'last_login_at')) {
            $lastLoginAt = User::max('last_login_at');
        }

        $metrics = [
            'users_total'       => $totalUsers,
            'users_active'      => $activeUsers,
            'users_locked'      => $lockedUsers,
            'roles_total'       => $rolesTotal,
            'permissions_total' => $permissionsTotal,
            'admins_count'      => $adminsCount,
            'last_login_at'     => $lastLoginAt,
        ];

        // ====== سجلات الدخول (اختياري – لو عندك جدول login_logs) ======
        if (Schema::hasTable('login_logs')) {
            $recentLogins = DB::table('login_logs')
                ->orderByDesc('created_at')
                ->limit(15)
                ->get();
        } else {
            $recentLogins = collect();
        }

        // ====== الأدوار مع عدد المستخدمين والصلاحيات ======
        $rolesWithCounts = Role::withCount(['users', 'permissions'])
            ->orderByDesc('users_count')
            ->get();

        // ====== صلاحيات حساسة (تقدر تعدل الأسماء على حسب نظامك) ======
        $sensitivePermissionNames = [
            'users.view',
            'users.manage',
            'roles.view',
            'roles.manage',
            'permissions.view',
            'permissions.manage',
            'settings.manage',
            'finance.lockers.manage',
            'finance.banks.manage',
            'security.manage',
        ];

        $sensitivePermissions = Permission::whereIn('name', $sensitivePermissionNames)->get();

        return view('security.dashboard', [
            'metrics'              => $metrics,
            'recentLogins'         => $recentLogins,
            'rolesWithCounts'      => $rolesWithCounts,
            'sensitivePermissions' => $sensitivePermissions,
        ]);
    }
}
