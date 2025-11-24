<?php

namespace App\Http\Controllers\security;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\User; // في مشروعك الحالي
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Carbon\Carbon;

class securitydashboardcontroller extends Controller
{
    public function index(Request $request)
    {
        $today = Carbon::today();

        // المستخدمين مع الأدوار
        $users = User::with('roles')
            ->orderBy('id', 'desc')
            ->get();

        // الأدوار مع الصلاحيات
        $roles = Role::with('permissions')
            ->orderBy('name')
            ->get();

        // كل الصلاحيات
        $permissions = Permission::orderBy('name')->get();

        $stats = [
            'users_total'       => User::count(),
            'roles_total'       => Role::count(),
            'permissions_total' => Permission::count(),
            'users_with_roles'  => User::has('roles')->count(),
        ];

        return view('security.dashboard', compact(
            'today',
            'users',
            'roles',
            'permissions',
            'stats'
        ));
    }

    public function storeRole(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:190|unique:roles,name',
        ], [
            'name.required' => trans('validation.required', ['attribute' => trans('main_trans.role_name')]),
            'name.unique'   => trans('validation.unique', ['attribute' => trans('main_trans.role_name')]),
        ]);

        Role::create([
            'name'       => $request->name,
            'guard_name' => 'web',
        ]);

        return back()->with('success', trans('main_trans.role_created_successfully'));
    }

    public function storePermission(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:190|unique:permissions,name',
        ], [
            'name.required' => trans('validation.required', ['attribute' => trans('main_trans.permission_name')]),
            'name.unique'   => trans('validation.unique', ['attribute' => trans('main_trans.permission_name')]),
        ]);

        Permission::create([
            'name'       => $request->name,
            'guard_name' => 'web',
        ]);

        return back()->with('success', trans('main_trans.permission_created_successfully'));
    }

    public function syncUserRoles(Request $request, User $user)
    {
        $data = $request->validate([
            'roles'   => 'array',
            'roles.*' => 'exists:roles,name',
        ]);

        $roles = $data['roles'] ?? [];

        $user->syncRoles($roles);

        return back()->with('success', trans('main_trans.user_roles_updated'));
    }

    public function syncRolePermissions(Request $request, Role $role)
    {
        $data = $request->validate([
            'permissions'   => 'array',
            'permissions.*' => 'exists:permissions,name',
        ]);

        $perms = $data['permissions'] ?? [];

        $role->syncPermissions($perms);

        return back()->with('success', trans('main_trans.role_permissions_updated'));
    }
}
