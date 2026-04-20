<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * 系统配置
 * Class Config
 *
 * @package App\Models
 * @mixin \Eloquent
 */
class Config extends Model
{
    protected $table = 'config';
    protected $primaryKey = 'id';
    public $timestamps = false;

}