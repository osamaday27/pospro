<?php

namespace App;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasRoles;
    use Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */

        protected $guard_name = 'web';

    protected $fillable = [
        'name', 'email', 'password', 'roles_name', 'Status',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'roles_name' => 'array',

    ];

    public function warehousesManaged(): BelongsToMany
    {
        return $this->belongsToMany(
            \App\models\inventory\warehouse::class,
            'warehouse_managers',
            'user_id',
            'warehouse_id'
        )->withPivot('is_primary', 'can_issue', 'can_receive', 'can_adjust', 'can_report', 'status', 'notes')
            ->withTimestamps();
    }
}
