<?php

namespace App\Models;

use Auth;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;

/**
 * 用户信息
 * Class User
 *
 * @package App\Models
 * @mixin \Eloquent
 */
class User extends Authenticatable
{
    use Notifiable;
    protected $table = 'user';
    protected $primaryKey = 'id';
    protected $fillable = [
        'collect',
        'history',
        'last_login',
    ];

    function scopeUid($query)
    {
        return $query->where('id', Auth::user()->id);
    }

    function referral()
    {
        return $this->hasOne(User::class, 'id', 'referral_uid');
    }
}