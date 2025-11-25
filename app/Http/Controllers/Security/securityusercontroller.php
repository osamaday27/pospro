<?php

namespace App\Http\Controllers\Security;

use App\Http\Controllers\Controller;
use App\User; // لمشروعك الحالي (لو عندك App\Models\User عدل هنا)
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Role;

class securityusercontroller extends Controller
{
    /**
     * عرض قائمة المستخدمين + الأدوار
     */
    public function index(Request $request)
    {
        $query = User::query()->with('roles');

        // فلتر بحث بالاسم / البريد
        if ($search = $request->get('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // فلتر بالدور
        if ($roleName = $request->get('role')) {
            $query->whereHas('roles', function ($q) use ($roleName) {
                $q->where('name', $roleName);
            });
        }

        $users = $query->orderByDesc('id')->get();
        $roles = Role::withCount(['users', 'permissions'])->orderBy('name')->get();

        return view('security.users.index', compact('users', 'roles'));
    }

    /**
     * فورم إنشاء مستخدم جديد
     */
    public function create()
    {
        $roles = Role::orderBy('name')->get();
        $hasStatusColumn = Schema::hasColumn('users', 'status');

        return view('security.users.create', compact('roles', 'hasStatusColumn'));
    }

    /**
     * حفظ مستخدم جديد
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'status' => ['nullable', 'in:active,inactive,blocked,locked'],
            'roles' => ['nullable', 'array'],
            'roles.*' => ['exists:roles,name'],
        ], [], [
            'name' => __('security.col_user_name'),
            'email' => __('security.col_user_email'),
            'password' => __('security.col_user_password'),
        ]);

        $roles = $request->input('roles', []);   // ✅ هنستخدمها أكثر من مرة

        $user = new User;
        $user->name = $request->input('name');
        $user->email = $request->input('email');
        $user->password = Hash::make($request->input('password'));

        // ✅ حالة المستخدم (لو العمود موجود)
        if (\Schema::hasColumn('users', 'status') || \Schema::hasColumn('users', 'Status')) {
            $user->status = $request->input('status', 'active');
        }

        // ✅ تعبئة roles_name حتى لا يعطي خطأ NOT NULL
        if (\Schema::hasColumn('users', 'roles_name')) {
            // ممكن تخزنها كـ JSON أو نص مفصول بفواصل
            $user->roles_name = ! empty($roles)
                ? implode(',', $roles)    // مثال: "Admin,Finance,POS"
                : '';                     // قيمة فاضية لكن ليست NULL
        }

        $user->save();

        // ✅ ربط الأدوار في جدول Spatie
        if (! empty($roles)) {
            $user->syncRoles($roles);
        }

        return redirect()
            ->route('security.users.index')
            ->with('success', __('security.msg_user_created') ?? 'تم إنشاء المستخدم بنجاح.');
    }

    /**
     * عرض تفاصيل مستخدم
     */
    public function show($id)
    {
        $user = User::with('roles', 'permissions')->findOrFail($id);

        return view('security.users.show', compact('user'));
    }

    /**
     * فورم تعديل مستخدم
     */
    public function edit($id)
    {
        $user = User::with('roles')->findOrFail($id);
        $roles = Role::orderBy('name')->get();
        $hasStatusColumn = Schema::hasColumn('users', 'status');

        return view('security.users.edit', compact('user', 'roles', 'hasStatusColumn'));
    }

    /**
     * تحديث بيانات المستخدم
     */
    public function update(Request $request, $id)
    {
        $user = User::with('roles')->findOrFail($id);

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
            'status' => ['nullable', 'in:active,inactive,blocked,locked'],
            'roles' => ['nullable', 'array'],
            'roles.*' => ['exists:roles,name'],
        ]);

        $roles = $request->input('roles', []);

        $user->name = $request->input('name');
        $user->email = $request->input('email');

        if ($request->filled('password')) {
            $user->password = Hash::make($request->input('password'));
        }

        if (\Schema::hasColumn('users', 'status') || \Schema::hasColumn('users', 'Status')) {
            $user->status = $request->input('status', $user->status ?? 'active');
        }

        if (\Schema::hasColumn('users', 'roles_name')) {
            $user->roles_name = ! empty($roles) ? implode(',', $roles) : ($user->roles_name ?? '');
        }

        $user->save();

        $user->syncRoles($roles);

        return redirect()
            ->route('security.users.index')
            ->with('success', __('security.msg_user_updated') ?? 'تم تحديث بيانات المستخدم بنجاح.');
    }

    /**
     * حذف مستخدم
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // منع حذف المستخدم الحالي
        if (auth()->id() === $user->id) {
            return redirect()
                ->route('security.users.index')
                ->with('error', __('security.msg_cannot_delete_self') ?? 'لا يمكن حذف المستخدم الحالي.');
        }

        $user->syncRoles([]);
        $user->delete();

        return redirect()
            ->route('security.users.index')
            ->with('success', __('security.msg_user_deleted') ?? 'تم حذف المستخدم بنجاح.');
    }
}
