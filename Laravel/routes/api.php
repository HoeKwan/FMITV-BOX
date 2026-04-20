<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::group(['middleware' => ['isForbidden']], function () {

    Route::namespace('Api')->group(function () {
        Route::get('aboutPage', 'ApiController@aboutPage'); // 关于
        Route::get('getJson', 'ApiController@getInfo'); // 获取点播信息
        Route::get('getLive', 'ApiController@getLive'); // 获取直播信息
        Route::get('epg', 'ApiController@epg'); // EPG
        Route::any('getloginData', 'ApiController@loginDevice'); // 获取登录信息
        Route::any('userRecordData', 'ApiController@userRecordData'); // 提交记录播放历史和个人收藏信息
    });

});