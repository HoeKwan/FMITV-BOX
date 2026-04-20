<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * 频道
 * Class Channel
 *
 * @package App\Models
 * @mixin \Eloquent
 */
class Channel extends Model
{
    protected $fillable = ['category', 'name', 'url'];
    protected $table = 'channels';
    protected $primaryKey = 'id';
    public $timestamps = false;

}