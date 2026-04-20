<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * 解析接口
 * Class Parses
 *
 * @package App\Models
 * @mixin \Eloquent
 */
class Parses extends Model
{
    protected $table = 'parses';
    protected $primaryKey = 'id';
    protected $fillable = ['id', 'name', 'enable', 'type', 'sort', 'flags', 'useragent'];
    public $timestamps = false;

}