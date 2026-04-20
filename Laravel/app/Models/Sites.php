<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * 点播站点
 * Class Sites
 *
 * @package App\Models
 * @mixin \Eloquent
 */
class Sites extends Model
{
    protected $table = 'sites';
    protected $primaryKey = 'id';
    protected $fillable = ['id', 'site', 'name', 'enable', 'api', 'type', 'sort', 'searchable', 'quickSearch', 'filterable', 'changeable', 'ext', 'playUrl', 'jar', 'categories'];
    public $timestamps = false;

}