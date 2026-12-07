<?php

namespace App\Http\Controllers\Security;

use App\Http\Controllers\Controller;
use App\Http\Requests\Security\UserRequest;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class securityusercontroller extends Controller
{
    /** قائمة المستخدمين مع فلترة بالاسم/البريد والدور */
    public function index(Request $request)
    {
        $search = trim((string) $request->get('q'));
        $roleName = $request->get('role');

        $users = User::query()
            ->with('roles:id,name')
            ->when($search !== '', fn ($q) => $q->where(fn ($w) => $w
                ->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")))
            ->when($roleName, fn ($q) => $q->whereHas('roles', fn ($r) => $r->where('name', $roleName)))
            ->orderByDesc('id')
            ->paginate(25)
            ->withQueryString();

        $roles = Role::withCount(['users', 'permissions'])->orderBy('name')->get();

        return view('security.users.index', compact('users', 'roles'));
    }

    public function create(Request $request)
    {
        return view('security.users.create', [
            'roles' => $this->assignableRoles($request),
            'hasStatusColumn' => true,
        ]);
    }

    public function store(UserRequest $request)
    {
        $data = $request->validated();
        $roles = $data['roles'] ?? [];

        DB::transaction(function () use ($data, $roles) {
            $user = new User();
            $user->name = $data['name'];
            $user->email = $data['email'];
            $user->password = Hash::make($data['password']);
            $user->Status = $data['status'] ?? 'active';
            $user->roles_name = $roles;
            $user->email_verified_at = now();
            $user->save();

            $user->syncRoles($roles);
        });

        return redirect()
            ->route('security.users.index')
            ->with('success', __('security.msg_user_created'));
    }

    public function show(int $user)
    {
        $user = User::with('roles', 'permissions')->findOrFail($user);

        return view('security.users.show', compact('user'));
    }

    public function edit(Request $request, int $user)
    {
        $user = User::with('roles')->findOrFail($user);
        $this->guardSuperAdminTarget($request, $user);

        return view('security.users.edit', [
            'user' => $user,
            'roles' => $this->assignableRoles($request),
            'hasStatusColumn' => true,
        ]);
    }

    public function update(UserRequest $request, int $user)
    {
        $user = User::findOrFail($user);
        $this->guardSuperAdminTarget($request, $user);

        $data = $request->validated();
        $roles = $data['roles'] ?? [];

        DB::transaction(function () use ($user, $data, $roles) {
            $user->name = $data['name'];
            $user->email = $data['email'];
            if (! empty($data['password'])) {
                $user->password = Hash::make($data['password']);
            }
            $user->Status = $data['status'] ?? ($user->Status ?: 'active');
            $user->roles_name = $roles;
            $user->save();

            $user->syncRoles($roles);
        });

        return redirect()
            ->route('security.users.index')
            ->with('success', __('security.msg_user_updated'));
    }

    public function destroy(Request $request, int $user)
    {
        $user = User::findOrFail($user);

        // مقارنة رقمية: MySQL قد يعيد المعرّف نصاً فتفشل المقارنة الصارمة (is / ===)
        if ((int) $request->user()->getKey() === (int) $user->getKey()) {
            return redirect()
                ->route('security.users.index')
                ->with('error', __('security.msg_cannot_delete_self'));
        }

        $this->guardSuperAdminTarget($request, $user);

        DB::transaction(function () use ($user) {
            $user->syncRoles([]);
            $user->delete();
        });

        return redirect()
            ->route('security.users.index')
            ->with('success', __('security.msg_user_deleted'));
    }

    /* ===================================================================== */

    private function assignableRoles(Request $request)
    {
        return Role::query()
            ->whereIn('name', UserRequest::assignableRoleNames($request->user()))
            ->orderBy('name')
            ->get();
    }

    /** لا يُسمح بتعديل/حذف حساب مدير نظام إلا من مدير نظام */
    private function guardSuperAdminTarget(Request $request, User $target): void
    {
        abort_if($target->hasRole('super_admin') && ! $request->user()->hasRole('super_admin'), 403);
    }
}
