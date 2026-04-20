<?php

namespace App\Http\Controllers\Admin;

use App\Components\Helpers;
use App\Models\Devices;
use App\Models\User;
use App\Models\UserBanLog;
use App\Models\UserLoginLog;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use Auth;
use Hash;
use Session;
use Response;

/**
 * 用户控制器
 *
 * Class userController
 *
 * @package App\Http\Controllers
 */
class userController extends Controller
{
    protected static $systemConfig;

    function __construct()
    {
        self::$systemConfig = Helpers::systemConfig();
    }


    // 用户列表
    public function userList(Request $request)
    {
        $id = intval($request->get('id'));
        $username = trim($request->get('username'));
        $expireWarning = $request->get('expireWarning');
        $status = $request->get('status');

        $query = User::query();
        if (!empty($id)) {
            $query->where('id', $id);
        }

        if (!empty($username)) {
            $query->where('username', 'like', '%' . $username . '%');
        }

        if ($status != '') {
            $query->where('status', intval($status));
        }

        // 临近过期提醒
        if ($expireWarning) {
            $query->where('expire_time', '>=', date('Y-m-d', strtotime("now")))->where('expire_time', '<=', date('Y-m-d', strtotime("+" . self::$systemConfig['expire_days'] . " days")));
        }

        $userList = $query->orderBy('id', 'desc')->paginate(15)->appends($request->except('page'));
        foreach ($userList as &$user) {
            if ($user->expire_time < date('Y-m-d', strtotime("now"))) {
                $user->expireWarning = -1; // 已过期
            } elseif ($user->expire_time == date('Y-m-d', strtotime("now"))) {
                $user->expireWarning = 0; // 今天过期
            } elseif ($user->expire_time > date('Y-m-d', strtotime("now")) && $user->expire_time <= date('Y-m-d', strtotime("+30 days"))) {
                $user->expireWarning = 1; // 最近一个月过期
            } else {
                $user->expireWarning = 2; // 大于一个月过期
            }
        
        }

        $view['userList'] = $userList;

        return Response::view('admin.user.userList', $view);
    }
    
    // 用户设备列表
    public function devicesList(Request $request)
    {
        $username = trim($request->get('username'));
        $query = Devices::query()->with(['user'])->orderBy('user_id', 'asc');

        if ($username) {
            $query->whereHas('user', function ($q) use ($username) {
                $q->where('username', 'like', '%' . $username . '%');
            });
        }
        
        $devicesQuery = $query->whereNotNull('model')->whereNotNull('android_id')->orderBy('updated_at', 'desc');
    
        $view['list'] = $devicesQuery->paginate(15)->appends($request->except('page'));
    
        return view('admin.user.devices', $view);
    }

    // 删除用户设备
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

    // 添加账号
    public function addUser(Request $request)
    {
        if ($request->isMethod('POST')) {
            // 校验username是否已存在
            $exists = User::query()->where('username', $request->get('username'))->first();
            if ($exists) {
                return Response::json(['status' => 'fail', 'data' => '', 'message' => '用户名已存在，请重新输入']);
            }

            $user = new User();
            $user->username = trim($request->get('username'));
            $user->password = trim($request->get('password')) ? Hash::make(trim($request->get('password'))) : Hash::make(Helpers::makeRandStr());
            $user->enable_time = empty($request->get('enable_time')) ? date('Y-m-d') : $request->get('enable_time');
            $user->expire_time = empty($request->get('expire_time')) ? date('Y-m-d', strtotime("+365 days")) : $request->get('expire_time');
            $user->remark = str_replace("eval", "", str_replace("atob", "", $request->get('remark')));
            $user->is_admin = 0;
            $user->reg_ip = Helpers::getClientIp();
            $user->referral_uid = 0;
            $user->status = $request->get('status') ? $request->get('status') : 1;
            $user->save();

            if ($user->id) {
                return Response::json(['status' => 'success', 'data' => '', 'message' => '添加成功']);
            } else {
                return Response::json(['status' => 'fail', 'data' => '', 'message' => '添加失败']);
            }
        } else {
            return Response::view('admin.user.addUser');
        }
    }

    // 生成账号
    public function batchAddUsers(Request $request)
    {
        DB::beginTransaction();
        try {
            $user = new User();
            $user->username = '随机生成-' . Helpers::makeRandStr();
            $user->password = Hash::make(Helpers::makeRandStr());
            $user->enable_time = date('Y-m-d');
            $user->expire_time = date('Y-m-d', strtotime("+365 days"));
            $user->remark = '';
            $user->reg_ip = Helpers::getClientIp();
            $user->referral_uid = 0;
            $user->status = 1;
            $user->save();
            DB::commit();

            return Response::json(['status' => 'success', 'data' => '', 'message' => '随机生成账号成功']);
        } catch (\Exception $e) {
            DB::rollBack();

            return Response::json(['status' => 'fail', 'data' => '', 'message' => '随机生成账号失败：' . $e->getMessage()]);
        }
    }

    // 编辑账号
    public function editUser(Request $request)
    {
        $id = intval($request->get('id'));

        if ($request->isMethod('POST')) {
            $username = trim($request->get('username'));
            $password = $request->get('password');
            $status = $request->get('status');
            $enable_time = $request->get('enable_time');
            $expire_time = $request->get('expire_time');
            $remark = str_replace("eval", "", str_replace("atob", "", $request->get('remark')));
            $is_admin = $request->get('is_admin');

            // 校验username是否已存在
            $exists = User::query()->where('id', '<>', $id)->where('username', $username)->first();
            if ($exists) {
                return Response::json(['status' => 'fail', 'data' => '', 'message' => '用户名已存在，请重新输入']);
            }

            // 禁止取消默认管理员
            if ($id == 1 && $is_admin == 0) {
                return Response::json(['status' => 'fail', 'data' => '', 'message' => '系统默认管理员不可取消']);
            }

            // 用户编辑前的信息
            $user = User::query()->where('id', $id)->first();

            DB::beginTransaction();
            try {
                $data = [
                    'username'             => $username,
                    'status'               => $status,
                    'enable_time'          => empty($enable_time) ? date('Y-m-d') : $enable_time,
                    'expire_time'          => empty($expire_time) ? date('Y-m-d', strtotime("+365 days")) : $expire_time,
                    'remark'               => $remark,
                ];

                // 只有admin才有权限操作管理员属性
                if (Auth::user()->id == 1) {
                    $data['is_admin'] = $is_admin;
                }

                if (!empty($password)) {
                    if (!(env('APP_DEMO') && $id == 1)) { // 演示环境禁止修改管理员密码
                        $data['password'] = Hash::make($password);
                    }
                }

                User::query()->where('id', $id)->update($data);

                DB::commit();

                return Response::json(['status' => 'success', 'data' => '', 'message' => '编辑成功']);
            } catch (\Exception $e) {
                DB::rollBack();
                Log::error('编辑用户信息异常：' . $e->getMessage());

                return Response::json(['status' => 'fail', 'data' => '', 'message' => '编辑失败']);
            }
        } else {
            $user = User::query()->where('id', $id)->first();
            $view['user'] = $user;
            return Response::view('admin.user.editUser', $view);
        }
    }

    // 删除用户
    public function delUser(Request $request)
    {
        $id = $request->get('id');

        if ($id <= 1) {
            return Response::json(['status' => 'fail', 'data' => '', 'message' => '系统管理员不可删除']);
        }

        DB::beginTransaction();
        try {
            User::query()->where('id', $id)->delete();
            UserLoginLog::query()->where('user_id', $id)->delete();

            DB::commit();

            return Response::json(['status' => 'success', 'data' => '', 'message' => '删除成功']);
        } catch (\Exception $e) {
            Log::error($e);
            DB::rollBack();

            return Response::json(['status' => 'fail', 'data' => '', 'message' => '删除失败']);
        }
    }

    // 用户封禁记录
    public function userBanLogList(Request $request)
    {
        $username = trim($request->get('username'));

        $query = UserBanLog::query()->with(['user'])->orderBy('id', 'desc');

        if ($username) {
            $query->whereHas('user', function ($q) use ($username) {
                $q->where('username', 'like', '%' . $username . '%');
            });
        }

        $view['list'] = $query->paginate(15)->appends($request->except('page'));

        return Response::view('admin.user.userBanLogList', $view);
    }

    // 转换成某个用户的身份
    public function switchToUser(Request $request)
    {
        $id = $request->get('user_id');

        $user = User::query()->find($id);
        if (!$user) {
            return Response::json(['status' => 'fail', 'data' => '', 'message' => "用户不存在"]);
        }

        // 存储当前管理员ID，并将当前登录信息改成要切换的用户的身份信息
        Session::put('admin', Auth::user()->id);
        Auth::login($user);

        return Response::json(['status' => 'success', 'data' => '', 'message' => "身份切换成功"]);
    }
}
