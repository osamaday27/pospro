<?php

namespace App\Http\Controllers\Security;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class securityrolecontroller extends Controller
{
    /** أدوار أساسية يعتمد عليها النظام: لا تُحذف ولا يُغيّر اسمها */
    private const PROTECTED_ROLES = ['admin', 'super_admin'];

    /**
     * قائمة الأدوار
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
        // تجميع الصلاحيات حسب المجموعة لعرضها بشكل منظم في الفورم
        $permissions = Permission::orderBy('name')->get();
        
        // تجميع الصلاحيات حسب المجموعة (اختياري لمشروعك)
        $permissionsGrouped = $this->groupPermissionsByModule($permissions);

        return view('security.roles.create', compact('permissions', 'permissionsGrouped'));
    }

    /**
     * حفظ دور جديد
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => [
                'required', 
                'string', 
                'max:255', 
                'unique:roles,name'
            ],
            'permissions' => [
                'nullable',
                'array'
            ],
            'permissions.*' => [
                Rule::in($this->grantablePermissions($request)),
            ],
        ], [
            'name.required' => 'اسم الدور مطلوب.',
            'name.unique' => 'هذا الاسم مستخدم بالفعل.',
            'permissions.*.in' => 'لا يمكنك منح صلاحية لا تملكها.',
        ]);

        DB::transaction(function () use ($request) {
            $role = Role::create([
                'name' => trim($request->input('name')),
                'guard_name' => 'web',
            ]);

            $role->syncPermissions($request->input('permissions', []));
        });

        return redirect()
            ->route('security.roles.index')
            ->with('success', 'تم إنشاء الدور بنجاح.');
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
    public function edit(Request $request, $id)
    {
        $role = Role::with('permissions')->findOrFail($id);
        $this->guardProtectedRole($request, $role);
        $permissions = Permission::orderBy('name')->get();
        
        // تجميع الصلاحيات حسب المجموعة
        $permissionsGrouped = $this->groupPermissionsByModule($permissions);
        
        // جلب الصلاحيات المرتبطة بالدور
        $rolePermissions = $role->permissions->pluck('name')->toArray();

        return view('security.roles.edit', compact('role', 'permissions', 'permissionsGrouped', 'rolePermissions'));
    }

    /**
     * تحديث دور
     */
    public function update(Request $request, $id)
    {
        $role = Role::with('permissions')->findOrFail($id);
        $this->guardProtectedRole($request, $role);

        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('roles', 'name')->ignore($role->id),
            ],
            'permissions' => [
                'nullable',
                'array'
            ],
            'permissions.*' => [
                Rule::in($this->grantablePermissions($request)),
            ],
        ], [
            'name.required' => 'اسم الدور مطلوب.',
            'name.unique' => 'هذا الاسم مستخدم بالفعل.',
            'permissions.*.in' => 'لا يمكنك منح صلاحية لا تملكها.',
        ]);

        DB::transaction(function () use ($request, $role) {
            // أسماء الأدوار الأساسية ثابتة لأن الكود يعتمد عليها
            if (! in_array($role->name, self::PROTECTED_ROLES, true)) {
                $role->update(['name' => trim($request->input('name'))]);
            }

            // لا تُسقط صلاحيات يملكها الدور ولا يملكها المُعدِّل (لا يستطيع رؤيتها أصلاً)
            $untouchable = $role->permissions->pluck('name')->diff($this->grantablePermissions($request));
            $role->syncPermissions($untouchable->merge($request->input('permissions', []))->unique()->values()->all());
        });

        return redirect()
            ->route('security.roles.index')
            ->with('success', 'تم تحديث الدور بنجاح.');
    }

    /**
     * حذف دور
     */
    public function destroy($id)
    {
        $role = Role::withCount('users')->findOrFail($id);

        // منع حذف الأدوار الأساسية
        if (in_array($role->name, self::PROTECTED_ROLES, true)) {
            return redirect()
                ->route('security.roles.index')
                ->with('error', 'لا يمكن حذف دور أساسي للنظام.');
        }

        // منع حذف دور له مستخدمين
        if ($role->users_count > 0) {
            return redirect()
                ->route('security.roles.index')
                ->with('error', 'لا يمكن حذف دور مرتبط بمستخدمين. قم بنقل المستخدمين أولاً.');
        }

        $role->syncPermissions([]);
        $role->delete();

        return redirect()
            ->route('security.roles.index')
            ->with('success', 'تم حذف الدور بنجاح.');
    }

    /** الصلاحيات التي يحق للمستخدم الحالي منحها: مدير النظام = الكل، غيره = ما يملكه فقط */
    private function grantablePermissions(Request $request): array
    {
        $actor = $request->user();

        return $actor->hasRole('super_admin')
            ? Permission::pluck('name')->all()
            : $actor->getAllPermissions()->pluck('name')->all();
    }

    /** دور مدير النظام لا يعدّله إلا مدير نظام */
    private function guardProtectedRole(Request $request, Role $role): void
    {
        abort_if($role->name === 'super_admin' && ! $request->user()->hasRole('super_admin'), 403);
    }

    /**
     * دالة مساعدة لتجميع الصلاحيات حسب الموديول
     */
    private function groupPermissionsByModule($permissions)
    {
        $grouped = [];
        
        foreach ($permissions as $permission) {
            // استخراج اسم الموديول من اسم الصلاحية (مثل: customers.view → customers)
            $module = explode('.', $permission->name)[0] ?? 'other';
            
            if (!isset($grouped[$module])) {
                $grouped[$module] = [];
            }
            
            $grouped[$module][] = $permission;
        }
        
        // ترتيب الموديولات
        ksort($grouped);
        
        return $grouped;
    }
}