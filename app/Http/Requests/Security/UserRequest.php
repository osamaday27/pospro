<?php

namespace App\Http\Requests\Security;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('security.users.manage');
    }

    public function rules(): array
    {
        $userId = $this->route('user');

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($userId)],
            'password' => [$userId ? 'nullable' : 'required', 'string', 'min:8', 'confirmed'],
            'status' => ['nullable', Rule::in(['active', 'inactive', 'blocked', 'locked'])],
            'roles' => ['nullable', 'array'],
            // لا يستطيع إلا مدير النظام منح دور مدير النظام
            'roles.*' => ['string', Rule::in(self::assignableRoleNames($this->user()))],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => __('security.col_user_name'),
            'email' => __('security.col_user_email'),
            'password' => __('security.col_user_password'),
        ];
    }

    /** أسماء الأدوار التي يحق للمستخدم الحالي منحها */
    public static function assignableRoleNames($actor): array
    {
        return \Spatie\Permission\Models\Role::query()
            ->when(! $actor->hasRole('super_admin'), fn ($q) => $q->where('name', '!=', 'super_admin'))
            ->pluck('name')
            ->all();
    }
}
