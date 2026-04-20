<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * 设备清单
 * Class Devices
 *
 * @package App\Models
 * @mixin \Eloquent
 */
class Devices extends Model
{
    protected $table = 'devices';
    protected $primaryKey = 'id';
    protected $fillable = [
        'user_id',
        'model',
        'android_id',
        'appuser_uuid',
        'updated_at',
    ];

    function user()
    {
        return $this->hasOne(User::class, 'id', 'user_id');
    }
}