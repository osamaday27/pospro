<?php

namespace App\Http\Controllers\Security;

use App\Http\Controllers\Controller;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class securityusercontroller extends Controller
{
    /**
     * عرض قائمة المستخدمين + الأدوار (نفس الفيو اللي عملناه)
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

        return view('security.users.create', compact('roles'));
    }

    /**
     * حفظ مستخدم جديد
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'                  => ['required', 'string', 'max:255'],
            'email'                 => ['required', 'email', 'max:255', 'unique:users,email'],
            'password'              => ['required', 'string', 'min:6', 'confirmed'],
            'status'                => ['nullable', 'in:active,inactive,blocked,locked'],
            'roles'                 => ['nullable', 'array'],
            'roles.*'               => ['exists:roles,name'],
        ], [], [
            'name'     => __('security.col_user_name'),
            'email'    => __('security.col_user_email'),
            'password' => __('security.col_user_password'),
        ]);

        $user = new User();
        $user->name  = $request->input('name');
        $user->email = $request->input('email');
        $user->password = Hash::make($request->input('password'));

        if ($request->filled('status') && \Schema::hasColumn('users', 'status')) {
            $user->status = $request->input('status');
        }

        $user->save();

        // ربط الأدوار
        $roles = $request->input('roles', []);
        if (!empty($roles)) {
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
        $user  = User::with('roles')->findOrFail($id);
        $roles = Role::orderBy('name')->get();

        return view('security.users.edit', compact('user', 'roles'));
    }

    /**
     * تحديث بيانات المستخدم
     */
    public function update(Request $request, $id)
    {
        $user = User::with('roles')->findOrFail($id);

        $request->validate([
            'name'      => ['required', 'string', 'max:255'],
            'email'     => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'password'  => ['nullable', 'string', 'min:6', 'confirmed'],
            'status'    => ['nullable', 'in:active,inactive,blocked,locked'],
            'roles'     => ['nullable', 'array'],
            'roles.*'   => ['exists:roles,name'],
        ]);

        $user->name  = $request->input('name');
        $user->email = $request->input('email');

        if ($request->filled('password')) {
            $user->password = Hash::make($request->input('password'));
        }

        if ($request->filled('status') && \Schema::hasColumn('users', 'status')) {
            $user->status = $request->input('status');
        }

        $user->save();

        $roles = $request->input('roles', []);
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

        // لو مش عايز تحذف نفسك:
        if (auth()->id() === $user->id) {
            return redirect()
                ->route('security.users.index')
                ->with('error', __('security.msg_cannot_delete_self') ?? 'لا يمكن حذف المستخدم الحالي.');
        }

        $user->syncRoles([]); // إزالة الأدوار
        $user->delete();

        return redirect()
            ->route('security.users.index')
            ->with('success', __('security.msg_user_deleted') ?? 'تم حذف المستخدم بنجاح.');
    }
}
