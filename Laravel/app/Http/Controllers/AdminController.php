<?php

namespace App\Http\Controllers;

use App\Components\Helpers;
use App\Models\Article;
use App\Models\Config;
use App\Models\User;
use App\Models\EmailLog;
use Illuminate\Http\Request;
use Validator;
use Response;
use Log;

/**
 * 管理员控制器
 *
 * Class AdminController
 *
 * @package App\Http\Controllers
 */
class AdminController extends Controller
{
    protected static $systemConfig;

    function __construct()
    {
        self::$systemConfig = Helpers::systemConfig();
    }

    // 主页
    public function index(Request $request)
    {

        $view['totalUserCount'] = User::query()->count(); // 总用户数
        //$view['activeUserCount'] = User::query()->where('t', '>=', $past)->count(); // 活跃用户数
        //$view['unActiveUserCount'] = User::query()->where('t', '<=', $past)->where('enable', 1)->where('t', '>', 0)->count(); // 不活跃用户数
        //$view['nodeCount'] = SsNode::query()->count();

        return Response::view('admin.index', $view);
    }
    
    // 邮件发送日志列表
    public function emailLog(Request $request)
    {
        $view['list'] = EmailLog::query()->orderBy('id', 'desc')->paginate(15)->appends($request->except('page'));

        return Response::view('admin.toolbox.emailLog', $view);
    }
    
    // 系统设置
    public function system(Request $request)
    {
        $view = Helpers::systemConfig();
        return Response::view('admin.system', $view);
    }
    
    // 设置某个配置项
    public function setConfig(Request $request)
    {
        $name = trim($request->get('name'));
        $value = trim($request->get('value'));

        if (!$name) {
            return Response::json(['status' => 'fail', 'data' => '', 'message' => '设置失败：请求参数异常']);
        }

        // 屏蔽异常配置
        if (!array_key_exists($name, self::$systemConfig)) {
            return Response::json(['status' => 'fail', 'data' => '', 'message' => '设置失败：配置不存在']);
        }

        // 如果开启用户邮件重置密码，则先设置网站名称和网址
        if (in_array($name, ['is_reset_password', 'is_active_register']) && $value == '1') {
            $config = Config::query()->where('name', 'website_name')->first();
            if ($config->value == '') {
                return Response::json(['status' => 'fail', 'data' => '', 'message' => '设置失败：启用该配置需要先设置【网站名称】']);
            }

            $config = Config::query()->where('name', 'website_url')->first();
            if ($config->value == '') {
                return Response::json(['status' => 'fail', 'data' => '', 'message' => '设置失败：启用该配置需要先设置【网站地址】']);
            }
        }

        // 演示环境禁止修改特定配置项
        if (env('APP_DEMO')) {
            $denyConfig = [
                'website_url',
                'min_rand_traffic',
                'max_rand_traffic',
                'push_bear_send_key',
                'push_bear_qrcode',
                'is_forbid_china',
                'website_security_code'
            ];

            if (in_array($name, $denyConfig)) {
                return Response::json(['status' => 'fail', 'data' => '', 'message' => '演示环境禁止修改该配置']);
            }
        }

        // 更新配置
        Config::query()->where('name', $name)->update(['value' => $value]);
        
        return Response::json(['status' => 'success', 'data' => '', 'message' => '操作成功']);
    }

}
