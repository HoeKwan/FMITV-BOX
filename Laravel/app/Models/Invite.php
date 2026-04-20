<?php

namespace App\Models;

use Auth;
use Illuminate\Database\Eloquent\Model;

/**
 * 邀请码
 * Class Invite
 *
 * @package App\Models
 * @mixin \Eloquent
 */
class Invite extends Model
{
    protected $table = 'invite';
    protected $primaryKey = 'id';
    protected $dates = ['updated_at'];

    function user()
    {
        return $this->hasOne(User::class, 'id', 'uid');
    }

}