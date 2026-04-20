<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * 频道分类
 * Class Category
 *
 * @package App\Models
 * @mixin \Eloquent
 */
class Category extends Model
{
    protected $table = 'category';
    protected $primaryKey = 'id';
    public $timestamps = false;

}