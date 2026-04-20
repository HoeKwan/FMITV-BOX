<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * 用户封禁日志
 * Class UserBanLog
 *
 * @package App\Models
 * @mixin \Eloquent
 */
class UserBanLog extends Model
{
    protected $table = 'user_ban_log';
    protected $primaryKey = 'id';

    function user()
    {
        return $this->hasOne(User::class, 'id', 'user_id');
    }
}