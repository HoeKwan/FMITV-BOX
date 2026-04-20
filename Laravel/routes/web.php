<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// 主页
Route::group(['middleware' => ['isForbidden']], function () {
    Route::any('/', 'AuthController@index'); // 登录
    
    Route::get('/jmtv.ts', 'VideoController@jmtvTs');
    Route::get('/jmtv2Ts.ts', 'VideoController@jmtv2Ts');
    Route::get('/hkdvb.ts', 'VideoController@hkdvbTs');
    Route::get('/hkdvb2Ts.ts', 'VideoController@hkdvb2Ts');
    
});
Route::group(['middleware' => ['isForbidden', 'affiliate']], function () {
    Route::any('login', 'AuthController@login')->middleware('isSecurity'); // 登录
    Route::get('logout', 'AuthController@logout'); // 退出
    Route::any('register', 'AuthController@register'); // 注册
    Route::any('resetPassword', 'AuthController@resetPassword'); // 重设密码
    Route::any('reset/{token}', 'AuthController@reset'); // 重设密码
    Route::any('loginDevice/{uuid}', 'AuthController@loginDevice')->middleware('isSecurity'); // 设备登录
});

// 管理页面
Route::group(['middleware' => ['isForbidden', 'isLogin', 'isAdmin']], function () {
    Route::get('admin', 'AdminController@index'); // 后台首页
    
     // 邀请码
    Route::namespace('Admin')->group(function () {
        Route::get('admin/inviteList', 'inviteController@inviteList'); // 邀请码列表
        Route::post('admin/makeInvite', 'inviteController@makeInvite'); // 生成邀请码
        Route::get('admin/exportInvite', 'inviteController@exportInvite'); // 导出邀请码
    });
    
     // 客服
    Route::namespace('Admin')->group(function () {
        Route::get('admin/contactList', 'contactController@contactList'); // 客服联系列表
        Route::any('admin/contactReply', 'contactController@contactReply'); // 客服联系
    });
    
     // 文章
    Route::namespace('Admin')->group(function () {
        Route::get('admin/article', 'articleController@article'); // 文章详情
        Route::get('admin/articleList', 'articleController@articleList'); // 文章列表
        Route::any('admin/addArticle', 'articleController@addArticle'); // 添加文章
        Route::any('admin/editArticle', 'articleController@editArticle'); // 编辑文章
        Route::post('admin/delArticle', 'articleController@delArticle'); // 删除文章
    });
    
     // 点播
    Route::namespace('Admin')->group(function () {
        Route::get('admin/sitesList', 'vodsController@sitesList'); // 点播站点列表
        Route::any('admin/addSite', 'vodsController@addSite'); // 添加点播站点
        Route::any('admin/editSite', 'vodsController@editSite'); // 编辑点播站点
        Route::post('admin/delSite', 'vodsController@delSite'); // 删除点播站点
        Route::post('admin/importSite', 'vodsController@importSite'); // 导入点播站点
        
        Route::get('admin/parsesList', 'vodsController@ParsesList'); // 解析接口列表
        Route::any('admin/addParse', 'vodsController@addParse'); // 添加解析接口
        Route::any('admin/editParse', 'vodsController@editParse'); // 编辑解析接口
        Route::post('admin/delParse', 'vodsController@delParse'); // 删除解析接口
        Route::post('admin/importParse', 'vodsController@importParse'); // 导入解析接口
    });
    
     // 频道
    Route::namespace('Admin')->group(function () {
        Route::any('admin/ChannelList', 'channelController@channelList'); // 频道列表
        Route::get('admin/showChannel', 'channelController@showChannel'); // 频道列表
    });
    
     // 用户
    Route::namespace('Admin')->group(function () {
        Route::get('admin/userList', 'userController@userList'); // 账号列表
        Route::any('admin/addUser', 'userController@addUser'); // 添加账号
        Route::any('admin/editUser', 'userController@editUser'); // 编辑账号
        Route::post('admin/delUser', 'userController@delUser'); // 删除账号
        Route::post('admin/batchAddUsers', 'userController@batchAddUsers'); // 批量生成账号
        Route::get('admin/userBanLogList', 'userController@userBanLogList'); // 用户封禁记录
        Route::any('admin/devicesList', 'userController@devicesList'); // 用户设备
        Route::post('admin/delDevice', 'userController@delDevice'); // 删除用户设备
        Route::post("admin/switchToUser", "userController@switchToUser"); // 转换成某个用户的身份
        Route::any('admin/sendMailtoUser', 'userController@sendMailtoUser'); // 发送邮件
    
    });
    
     // 工具箱
    Route::get('admin/emailLog', 'AdminController@emailLog'); // 邮件发送日志
    Route::get('logs', '\Rap2hpoutre\LaravelLogViewer\LogViewerController@index'); // 系统运行日志
    
    // 系统设置
    Route::get('admin/system', 'AdminController@system'); // 系统设置
    Route::post('admin/setConfig', 'AdminController@setConfig'); // 设置某个配置项
});

// 用户界面
Route::group(['middleware' => ['isForbidden', 'isLogin']], function () {
    
    Route::any('/user', 'UserController@index'); // 用户首页
    Route::any('contact', 'UserController@contact'); // 客服
    Route::any('devicesList', 'UserController@devicesList'); // 设备
    Route::post('delDevice', 'UserController@delDevice'); // 删除设备
    Route::any('profile', 'UserController@profile'); // 修改个人信息
    Route::post("switchToAdmin", "UserController@switchToAdmin"); // 转换成管理员的身份
    
    Route::get('liveList', 'WebPlayController@liveList'); // 直播列表
    Route::get('livePlay/{cate}/{channel}', 'WebPlayController@livePlay'); // 直播列表
    Route::get('livePlayer/{id}', 'WebPlayController@livePlayer'); // 播放器

});