<?php

namespace App\Http\Controllers;

use App\Components\Helpers;
use App\Models\Article;
use App\Models\Contact;
use App\Models\Devices;
use App\Models\User;
use App\Models\UserLoginLog;
use App\Mail\contactReply;
use Illuminate\Http\Request;
use Redirect;
use Response;
use Session;
use Mail;
use Auth;
use Hash;

/**
 * 用户控制器
 *
 * Class UserController
 *
 * @package App\Http\Controllers
 */
class UserController extends Controller
{
    protected static $systemConfig;

    function __construct()
    {
        self::$systemConfig = Helpers::systemConfig();
    }

    public function index(Request $request)
    {
        // 本月天数数据
        $monthDays = [];
        $monthHasDays = date("t");
        for ($i = 1; $i <= $monthHasDays; $i++) {
            $monthDays[] = $i;
        }

        $datetime1 = date_create(date('Y-m-d'));
        $datetime2 = date_create(Auth::user()->expire_time);
        $interval = date_diff($datetime1, $datetime2);
        
        $view['monthDays'] = "'" . implode("','", $monthDays) . "'";
        $view['expireDays'] = $interval->format('%a');
        $view['notice'] = Article::type(1)->orderBy('id', 'desc')->first(); // 公告

        return Response::view('user.index', $view);
    }

    // 修改个人资料
    public function profile(Request $request)
    {
        if ($request->isMethod('POST')) {
            $old_password = trim($request->input('old_password'));
            $new_password = trim($request->input('new_password'));

            // 修改密码
            if ($old_password && $new_password) {
                if (!Hash::check($old_password, Auth::user()->password)) {
                    return Redirect::to('profile#tab_1')->withErrors('旧密码错误，请重新输入');
                } elseif (Hash::check($new_password, Auth::user()->password)) {
                    return Redirect::to('profile#tab_1')->withErrors('新密码不可与旧密码一样，请重新输入');
                }

                // 演示环境禁止改管理员密码
                if (env('APP_DEMO') && Auth::user()->id == 1) {
                    return Redirect::to('profile#tab_1')->withErrors('演示环境禁止修改管理员密码');
                }

                $ret = User::uid()->update(['password' => Hash::make($new_password)]);
                if (!$ret) {
                    return Redirect::to('profile#tab_1')->withErrors('修改失败');
                } else {
                    return Redirect::to('profile#tab_1')->with('successMsg', '修改成功');
                }
            }

            return Redirect::to('profile#tab_1')->withErrors('非法请求');
        } else {
            $userid = Auth::user()->id;
            $view['loginlist'] = UserLoginLog::query()->where('user_id', $userid)->orderBy('id', 'desc')->limit(10)->get();
            return Response::view('user.profile', $view);
        }
    }
    
    // 客服回复
    public function contact(Request $request)
    {
        if ($request->isMethod('POST')) {
            
            if ($request->input('_upTime')) {
                $latestTime = Contact::query()->where('user_id', Auth::user()->id)->latest('created_at')->pluck('updated_at')->first();
                return Response::json(['status' => 'success', 'data' => $latestTime]);
            }
            
            $content = clean($request->input('content'));
            $content = str_replace("eval", "", str_replace("atob", "", $content));
            $content = substr($content, 0, 300);

            if (empty($content)) {
                return Response::json(['status' => 'fail', 'data' => '', 'message' => '提交内容不能为空']);
            }

            $obj = new Contact();
            $obj->user_id = Auth::user()->id;
            $obj->reply_id = Auth::user()->id;
            $obj->content = $content;
            $obj->save();
            
            Contact::query()->where('user_id', Auth::user()->id)->update(['updated_at' => date('Y-m-d H:i:s', time())]);

            if ($obj->id) {

                $username = Auth::user()->username;
                $title = "客服回复提醒";
                $content = "用户:【" . $username . "】" . "<br><br>" . $content;

                // 发邮件通知管理员
                if (self::$systemConfig['crash_warning_email']) {
                    $logId = Helpers::addEmailLog(self::$systemConfig['crash_warning_email'], $title, $content);
                    Mail::to(self::$systemConfig['crash_warning_email'])->send(new contactReply($logId, $title, $content));
                }

                return Response::json(['status' => 'success', 'data' => '', 'message' => '提交成功']);
            } else {
                return Response::json(['status' => 'fail', 'data' => '', 'message' => '提交失败']);
            }
        } else {
            $view['latestTime'] = Contact::query()->where('user_id', Auth::user()->id)->latest('created_at')->pluck('updated_at')->first();
            $view['contactList'] = Contact::query()->where('user_id', Auth::user()->id)->with('user')->orderBy('id', 'desc')->paginate(10);
            return Response::view('user.contact', $view);
        }
    }

    // 设备列表
    public function devicesList(Request $request)
    {
        $devicesQuery = Devices::query()
            ->where('user_id', Auth::user()->id)
            ->whereNotNull('model')
            ->whereNotNull('android_id')
            ->orderBy('id', 'asc');
    
        $view['list'] = $devicesQuery->paginate(15)->appends($request->except('page'));
    
        if ($request->expectsJson()) {
            // 如果请求期望 JSON 响应，直接返回 JSON 数据
            return response()->json(['devices' => $devicesQuery->get()]);
        } else {
            // 如果请求期望 HTML 响应，返回视图
            return view('user.devices', $view);
        }
    }

    // 删除设备
    public function delDevice(Request $request)
    {
        $id = $request->get('id');

        $ret = Devices::query()->where('id', $id)->delete();
        if ($ret) {
            return Response::json(['status' => 'success', 'data' => '', 'message' => '删除成功']);
        } else {
            return Response::json(['status' => 'fail', 'data' => '', 'message' => '删除失败']);
        }
    }

    // 转换成管理员的身份
    public function switchToAdmin(Request $request)
    {
        if (!Session::has('admin')) {
            return Response::json(['status' => 'fail', 'data' => '', 'message' => '非法请求']);
        }

        // 管理员信息重新写入user
        Auth::loginUsingId(Session::get('admin'));
        Session::forget('admin');

        return Response::json(['status' => 'success', 'data' => '', 'message' => "身份切换成功"]);
    }
    
}
