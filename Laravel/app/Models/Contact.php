<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Log;

/**
 * 客服联系
 * Class Contact
 *
 * @package App\Models
 * @mixin \Eloquent
 */
class Contact extends Model
{
    protected $table = 'contact';
    protected $primaryKey = 'id';

    function user()
    {
        return $this->hasOne(User::class, 'id', 'reply_id');
    }
    function uptime($query, $id)
    {
        return $query->where('user_id', $id)->latest('created_at')->pluck('updated_at')->first();
    }
    function is_admin($query, $id)
    {
        $reply_id = $query->where('user_id', $id)->latest('created_at')->pluck('reply_id')->first();
        return User::query()->where('id', $reply_id)->pluck('is_admin')->first();
    }
}