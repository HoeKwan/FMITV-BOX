<?php

namespace App\Http\Controllers;

use App\Components\Helpers;
use App\Components\IPIP;
use App\Components\QQWry;
use App\Models\Devices;
use App\Models\Invite;
use App\Models\User;
use App\Models\UserLoginLog;
use App\Models\Verify;
use App\Mail\resetPassword;
use Illuminate\Http\Request;
use Validator;
use Response;
use Redirect;
use Session;
use Cache;
use Auth;
use Mail;
use Hash;
use Log;

/**
 * 认证控制器
 *
 * Class AuthController
 *
 * @package App\Http\Controllers
 */
class AuthController extends Controller
{
    protected static $systemConfig;

    function __construct()
    {
        self::$systemConfig = Helpers::systemConfig();
    }
    
    // 主页
    public function index(Request $request)
    {
        if (Auth::check()) {
            return Redirect::to('/user');
        }
        
        return Response::view('index');
    }
    
    // 登录
    public function login(Request $request)
    {
        if ($request->isMethod('POST')) {
            $this->validate($request, [
                'username' => 'required',
                'password' => 'required'
            ], [
                'username.required' => '请输入用户名',
                'password.required' => '请输入密码'
            ]);

            // 验证账号并创建会话
            if (!Auth::attempt(['username' => $request->username, 'password' => $request->password], $request->remember)) {
                return Redirect::back()->withInput()->withErrors('用户名或密码错误');
            }

            // 校验普通用户账号状态
            if (!Auth::user()->is_admin) {
                if (Auth::user()->status < 0) {
                    Auth::logout(); // 强制销毁会话，因为Auth::attempt的时候会产生会话
                    return Redirect::back()->withInput()->withErrors('账号已禁用');
                }
            }

            // 写入登录日志
            $this->addUserLoginLog(Auth::user()->id, Helpers::getClientIp());

            // 更新登录信息
            User::uid()->update(['last_login' => time()]);

            return Redirect::to('/user');
        } else {
            if (Auth::check()) {
                return Redirect::to('/user');
            }
            
            return Response::view('auth.login');
        }
    }
    
    // 设备登录
    public function loginDevice(Request $request)
    {
        $uuidPattern = '/^[0-9a-fA-F]{8}-[0-9a-fA-F]{4}-4[0-9a-fA-F]{3}-[89abAB][0-9a-fA-F]{3}-[0-9a-fA-F]{12}$/';
        if (!$request->route('uuid') || !preg_match($uuidPattern, $request->route('uuid'))) {
            abort(404);
        }
        
        if ($request->isMethod('POST')) {
            
            $this->validate($request, [
                'username' => 'required',
                'password' => 'required'
            ], [
                'username.required' => '请输入用户名',
                'password.required' => '请输入密码'
            ]);
            
            $mail = ($request->mail == 'true') ? '@luo2888.cn' : '';

            // 验证账号并创建会话
            if (!Auth::attempt(['username' => $request->username . $mail, 'password' => $request->password], $request->remember)) {
                return Redirect::back()->withInput()->withErrors('用户名或密码错误');
            }

            // 校验普通用户账号状态
            if (Auth::user()->status < 0) {
                Auth::logout(); // 强制销毁会话，因为Auth::attempt的时候会产生会话
                return Redirect::back()->withInput()->withErrors('账号已禁用');
            }

            // 写入登录日志
            $this->addUserLoginLog(Auth::user()->id, Helpers::getClientIp());

            // 更新登录信息
            User::uid()->update(['last_login' => time()]);
            Devices::query()->where('appuser_uuid', $request->route('uuid'))->update(['user_id' => Auth::user()->id]);
            
            return Redirect::to('/devicesList');
            
        } else {
            
            $device_uuid = Devices::query()->where('appuser_uuid', $request->route('uuid'))->first();
            
            if (Auth::check()) {
                if($device_uuid === null){
                    Devices::create(['user_id' => Auth::user()->id,'appuser_uuid' => $request->route('uuid'),]);
                } elseif (!empty($device_uuid->appuser_uuid) && $device_uuid->user_id === 0) {
                    $device_uuid->update(['user_id' => Auth::user()->id]);
                }
                return Redirect::to('/devicesList');
            }
            
            if($device_uuid === null){
                Devices::create(['appuser_uuid' => $request->route('uuid'),]);
            }
            return Response::view('auth.login');
            
        }
    }

    // 退出
    public function logout(Request $request)
    {
        Auth::logout();

        return Redirect::to('login');
    }

    // 注册
    public function register(Request $request)
    {
        $cacheKey = 'register_times_' . md5(Helpers::getClientIp()); // 注册限制缓存key

        if ($request->isMethod('POST')) {
            $this->validate($request, [
                'username'   => 'required|email|unique:user',
                'password'   => 'required|min:6',
                'repassword' => 'required|same:password',
            ], [
                'username.required'   => '请输入用户名',
                'username.email'      => '用户名必须是合法邮箱',
                'username.unique'     => '用户已存在，如果忘记密码请找回密码',
                'password.required'   => '请输入密码',
                'password.min'        => '密码最少要6位数',
                'repassword.required' => '请再次输入密码',
                'repassword.same'     => '两次输入密码不一致'
            ]);

            // 防止重复提交
            if ($request->register_token != Session::get('register_token')) {
                return Redirect::back()->withInput()->withErrors('请勿重复请求，刷新一下页面再试试');
            } else {
                Session::forget('register_token');
            }

            // 是否开启注册
            if (!self::$systemConfig['is_register']) {
                return Redirect::back()->withErrors('系统维护，暂停注册');
            }

            // 如果需要邀请注册
            if (self::$systemConfig['is_invite_register']) {
                // 必须使用邀请码
                if (!$request->code) {
                    return Redirect::back()->withInput()->withErrors('请输入邀请码');
                }

                // 校验邀请码合法性
                if ($request->code) {
                    $codeEnable = Invite::query()->where('code', $request->code)->where('status', 0)->first();
                    if (!$codeEnable) {
                        return Redirect::back()->withInput($request->except(['code']))->withErrors('邀请码不可用，可能是已被使用');
                    }
                }
            }

            // 24小时内同IP注册限制
            if (self::$systemConfig['register_ip_limit']) {
                if (Cache::has($cacheKey)) {
                    $registerTimes = Cache::get($cacheKey);
                    if ($registerTimes >= self::$systemConfig['register_ip_limit']) {
                        return Redirect::back()->withInput($request->except(['code']))->withErrors('系统已开启防刷机制，请勿频繁注册');
                    }
                }
            }

            // 创建新用户
            $user = new User();
            $user->username = $request->username;
            $user->password = Hash::make($request->password);
            $user->enable_time = date('Y-m-d');
            $user->expire_time = '2099-12-31';
            $user->reg_ip = Helpers::getClientIp();
            $user->save();

            // 注册失败，抛出异常
            if (!$user->id) {
                return Redirect::back()->withInput()->withErrors('注册失败，请联系管理员');
            }

            // 注册次数+1
            if (Cache::has($cacheKey)) {
                Cache::increment($cacheKey);
            } else {
                Cache::put($cacheKey, 1, 1440); // 24小时
            }

            // 更新邀请码
            if (self::$systemConfig['is_invite_register'] && $request->code) {
                Invite::query()->where('code', $request->code)->update(['uid' => $user->id, 'status' => 1]);
            }

            User::query()->where('id', $user->id)->update(['status' => 1]);

            Session::flash('regSuccessMsg', '注册成功');

            return Redirect::to('login')->withInput();
        } else {
            Session::put('register_token', Helpers::makeRandStr(16));

            return Response::view('auth.register');
        }
    }

    // 重设密码页
    public function resetPassword(Request $request)
    {
        if ($request->isMethod('POST')) {
            // 校验请求
            $this->validate($request, [
                'username' => 'required|email'
            ], [
                'username.required' => '请输入用户名',
                'username.email'    => '用户名必须是合法邮箱'
            ]);

            // 是否开启重设密码
            if (!self::$systemConfig['is_reset_password']) {
                return Redirect::back()->withErrors('系统未开启重置密码功能，请联系管理员');
            }

            // 查找账号
            $user = User::query()->where('username', $request->username)->first();
            if (!$user) {
                return Redirect::back()->withErrors('账号不存在，请重试');
            }

            // 24小时内重设密码次数限制
            $resetTimes = 0;
            if (Cache::has('resetPassword_' . md5($request->username))) {
                $resetTimes = Cache::get('resetPassword_' . md5($request->username));
                if ($resetTimes >= self::$systemConfig['reset_password_times']) {
                    return Redirect::back()->withErrors('同一个账号24小时内只能重设密码' . self::$systemConfig['reset_password_times'] . '次，请勿频繁操作');
                }
            }

            // 生成取回密码的地址
            $token = md5(self::$systemConfig['website_name'] . $request->username . microtime());
            $verify = new Verify();
            $verify->type = 1;
            $verify->user_id = $user->id;
            $verify->token = $token;
            $verify->status = 0;
            $verify->save();

            // 发送邮件
            $resetPasswordUrl = self::$systemConfig['website_url'] . '/reset/' . $token;

            $logId = Helpers::addEmailLog($request->username, '重置密码', '请求地址：' . $resetPasswordUrl);
            Mail::to($request->username)->send(new resetPassword($logId, $resetPasswordUrl));

            Cache::put('resetPassword_' . md5($request->username), $resetTimes + 1, 1440);

            return Redirect::back()->with('successMsg', '重置成功，请查看邮箱');
        } else {
            return Response::view('auth.resetPassword');
        }
    }

    // 重设密码
    public function reset(Request $request, $token)
    {
        if (!$token) {
            return Redirect::to('login');
        }

        if ($request->isMethod('POST')) {
            $this->validate($request, [
                'password'   => 'required|min:6',
                'repassword' => 'required|same:password'
            ], [
                'password.required'   => '密码不能为空',
                'password.min'        => '密码最少要6位数',
                'repassword.required' => '密码不能为空',
                'repassword.min'      => '密码最少要6位数',
                'repassword.same'     => '两次输入密码不一致',
            ]);

            // 校验账号
            $verify = Verify::type(1)->with('user')->where('token', $token)->first();
            if (!$verify) {
                return Redirect::to('login');
            } elseif ($verify->status == 1) {
                return Redirect::back()->withErrors('该链接已失效');
            } elseif ($verify->user->status < 0) {
                return Redirect::back()->withErrors('账号已被禁用');
            } elseif (Hash::check($request->password, $verify->user->password)) {
                return Redirect::back()->withErrors('新旧密码一样，请重新输入');
            }

            // 更新密码
            $ret = User::query()->where('id', $verify->user_id)->update(['password' => Hash::make($request->password)]);
            if (!$ret) {
                return Redirect::back()->withErrors('重设密码失败');
            }

            // 置为已使用
            $verify->status = 1;
            $verify->save();

            return Redirect::back()->with('successMsg', '新密码设置成功，请自行登录');
        } else {
            $verify = Verify::type(1)->where('token', $token)->first();
            if (!$verify) {
                return Redirect::to('login');
            } elseif (time() - strtotime($verify->created_at) >= 1800) {
                // 置为已失效
                $verify->status = 2;
                $verify->save();
            }

            // 重新获取一遍verify
            $view['verify'] = Verify::type(1)->where('token', $token)->first();

            return Response::view('auth.reset', $view);
        }
    }

    /**
     * 添加用户登录日志
     *
     * @param string $userId 用户ID
     * @param string $ip     IP地址
     */
    private function addUserLoginLog($userId, $ip)
    {
        if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6)) {
            Log::info('识别到IPv6，尝试解析：' . $ip);
            $ipInfo = getIPv6($ip);
        } else {
            $ipInfo = QQWry::ip($ip); // 通过纯真IP库解析IPv4信息
            if (isset($ipInfo['error'])) {
                Log::info('无法识别IPv4，尝试使用IPIP的IP库解析：' . $ip);
                $ipip = IPIP::ip($ip);
                $ipInfo = [
                    'country'  => $ipip['country_name'],
                    'province' => $ipip['region_name'],
                    'city'     => $ipip['city_name']
                ];
            } else {
                // 判断纯真IP库获取的国家信息是否与IPIP的IP库获取的信息一致，不一致则用IPIP的（因为纯真IP库的非大陆IP准确率较低）
                $ipip = IPIP::ip($ip);
                if ($ipInfo['country'] != $ipip['country_name']) {
                    $ipInfo['country'] = $ipip['country_name'];
                    $ipInfo['province'] = $ipip['region_name'];
                    $ipInfo['city'] = $ipip['city_name'];
                }
            }
        }

        if (empty($ipInfo) || empty($ipInfo['country'])) {
            Log::warning("获取IP信息异常：" . $ip);
        }

        $log = new UserLoginLog();
        $log->user_id = $userId;
        $log->ip = $ip;
        $log->country = $ipInfo['country'] ?? '';
        $log->province = $ipInfo['province'] ?? '';
        $log->city = $ipInfo['city'] ?? '';
        $log->county = $ipInfo['county'] ?? '';
        $log->isp = $ipInfo['isp'] ?? ($ipInfo['organization'] ?? '');
        $log->area = $ipInfo['area'] ?? '';
        $log->save();
    }

    // 账号验证记录
    private function addVerify($userId, $token)
    {
        $verify = new Verify();
        $verify->type = 1;
        $verify->user_id = $userId;
        $verify->token = $token;
        $verify->status = 0;
        $verify->save();
    }
    

}