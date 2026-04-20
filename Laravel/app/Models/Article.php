<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * 文章
 * Class Article
 *
 * @package App\Models
 * @mixin \Eloquent
 */
class Article extends Model
{
    protected $table = 'article';
    protected $primaryKey = 'id';
    protected $dates = ['updated_at'];

    // 筛选类型
    function scopeType($query, $type)
    {
        return $query->where('type', $type);
    }
}