<?php

namespace App\Http\Controllers\Security;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class securityrolecontroller extends Controller
{
    /**
     * قائمة الأدوار (ممكن تعمل لها فيو منفصل security.roles.index)
     */
    public function index()
    {
        $roles = Role::withCount(['users', 'permissions'])
            ->orderBy('name')
            ->get();

        return view('security.roles.index', compact('roles'));
    }

    /**
     * فورم إنشاء دور جديد
     */
    public function create()
    {
        $permissions = Permission::orderBy('name')->get();

        return view('security.roles.create', compact('permissions'));
    }

    /**
     * حفظ دور جديد
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'        => ['required', 'string', 'max:255', 'unique:roles,name'],
            'guard_name'  => ['nullable', 'string', 'max:50'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['exists:permissions,name'],
        ], [], [
            'name' => __('security.col_role_name'),
        ]);

        $guard = $request->input('guard_name') ?: config('auth.defaults.guard', 'web');

        $role = Role::create([
            'name'       => $request->input('name'),
            'guard_name' => $guard,
        ]);

        $perms = $request->input('permissions', []);
        if (!empty($perms)) {
            $role->syncPermissions($perms);
        }

        return redirect()
            ->route('security.roles.index')
            ->with('success', __('security.msg_role_created') ?? 'تم إنشاء الدور بنجاح.');
    }

    /**
     * عرض دور بالتفصيل
     */
    public function show($id)
    {
        $role = Role::with(['permissions', 'users'])->findOrFail($id);

        return view('security.roles.show', compact('role'));
    }

    /**
     * فورم تعديل دور
     */
    public function edit($id)
    {
        $role        = Role::with('permissions')->findOrFail($id);
        $permissions = Permission::orderBy('name')->get();

        return view('security.roles.edit', compact('role', 'permissions'));
    }

    /**
     * تحديث دور
     */
    public function update(Request $request, $id)
    {
        $role = Role::with('permissions')->findOrFail($id);

        $request->validate([
            'name'        => ['required', 'string', 'max:255', 'unique:roles,name,' . $role->id],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['exists:permissions,name'],
        ]);

        $role->name = $request->input('name');
        $role->save();

        $perms = $request->input('permissions', []);
        $role->syncPermissions($perms);

        return redirect()
            ->route('security.roles.index')
            ->with('success', __('security.msg_role_updated') ?? 'تم تحديث الدور بنجاح.');
    }

    /**
     * حذف دور
     */
    public function destroy($id)
    {
        $role = Role::withCount('users')->findOrFail($id);

        // منع حذف دور له مستخدمين (اختياري)
        if ($role->users_count > 0) {
            return redirect()
                ->route('security.roles.index')
                ->with('error', __('security.msg_cannot_delete_role_with_users') ?? 'لا يمكن حذف دور مرتبط بمستخدمين.');
        }

        $role->syncPermissions([]);
        $role->delete();

        return redirect()
            ->route('security.roles.index')
            ->with('success', __('security.msg_role_deleted') ?? 'تم حذف الدور بنجاح.');
    }
}
