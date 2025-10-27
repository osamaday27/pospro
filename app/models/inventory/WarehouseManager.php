<?php

namespace App\Models\inventory;

use Illuminate\Database\Eloquent\Model;

class WarehouseManager extends Model
{
    protected $table = 'warehouse_managers';

    protected $fillable = [
        'warehouse_id','user_id',
        'is_primary','can_issue','can_receive','can_adjust','can_report',
        'status','notes'
    ];

    protected $casts = [
        'is_primary'  => 'boolean',
        'can_issue'   => 'boolean',
        'can_receive' => 'boolean',
        'can_adjust'  => 'boolean',
        'can_report'  => 'boolean',
    ];

    public function warehouse()
    {
        return $this->belongsTo(\App\models\inventory\warehouse::class, 'warehouse_id');
    }

    public function user()
    {
        // عندك الـ User تحت App\User
        return $this->belongsTo(\App\User::class, 'user_id');
    }
}
