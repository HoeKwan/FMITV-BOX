<?php

namespace App\Http\Controllers\Api;

use App\Components\Helpers;
use App\Components\IPIP;
use App\Components\QQWry;
use App\Models\Article;
use App\Models\Category;
use App\Models\Channel;
use App\Models\Devices;
use App\Models\Parses;
use App\Models\Sites;
use App\Models\User;
use App\Models\UserLoginLog;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Response;
use Validator;
use Auth;
use Log;

/**
 * API控制器
 *
 * Class ApiController
 *
 * @package App\Http\Controllers
 */

class ApiController extends Controller
{
    protected static $systemConfig;

    function __construct()
    {
        self::$systemConfig = Helpers::systemConfig();
    }
    
    // API
    public function getInfo(Request $request)
    {

        if(!$request->input('nocheck')) {
            
            $uuid = $request->header('UUID');
            
            if (!$uuid) {
                abort(403);
            }
            
        }
        
        $liveConfig = array([
            "name" => "live",
            "url" => Helpers::systemConfig()['website_url'] . '/api/getLive',
            "ua" => $request->header('User-Agent') . ' (' . Helpers::systemConfig()['live_ua'] . ')',
            "epg" => Helpers::systemConfig()['live_epg_url'],
            "logo" => Helpers::systemConfig()['live_logo_url'],
        ]);
        
        $sitedata = Sites::query()->where('enable', 1)->orderBy('sort', 'asc')->orderBy('id', 'asc')->get();
        foreach ($sitedata as $sites) {
            $site[] = [
                "key" => $sites['site'],
                "name" => $sites['name'],
                "type" => $sites['type'],
                "api" => $sites['api'],
                "searchable" => $sites['searchable'],
                "quickSearch" => $sites['quickSearch'],
                "filterable" => $sites['filterable'],
                "changeable" => $sites['changeable'],
            ];
        
            // 添加一个条件检查，只有在不为空时才添加键值
            if (!empty($sites['playUrl'])) {
                $site[count($site) - 1]["playUrl"] = $sites['playUrl'];
            }
            if (!empty($sites['jar'])) {
                $site[count($site) - 1]["jar"] = $sites['jar'];
            }
            if (!empty($sites['ext'])) {
                // 检查是否是 JSON 字符串
                $extData = json_decode($sites['ext'], true);
                // 如果不是 JSON 字符串，保持原始值
                if ($extData === null && json_last_error() !== JSON_ERROR_NONE) {
                    $extData = $sites['ext'];
                }
                $site[count($site) - 1]["ext"] = $extData;
            }
            if (!empty($sites['categories'])) {
                $cateArray = json_decode($sites['categories'], true);
                $site[count($site) - 1]["categories"] = $cateArray;
            }
        }
        
        $parses = [
            [
                "name" => "Web聚合",
                "type" => 3,
                "url" => "Web"
            ]
        ];
        
        $parsesdata = Parses::query()->where('enable', 1)->orderBy('sort', 'asc')->orderBy('id', 'asc')->get();
        foreach ($parsesdata as $parse) {
            $parses[] = [
                "name" => $parse['name'],
                "type" => $parse['type'],
                "url" => $parse['url'],
            ];
            
            if (!empty($parse->flags)) {
                $ext = [];
                $flags = json_decode($parse->flags, true);
                if ($flags) {
                    $ext['flag'] = $flags;
                }
                if (!empty($parse->useragent)) {
                    $ext['header']['User-Agent'] = $parse->useragent;
                }
                $parses[count($parses) - 1]["ext"] = $ext;
            }
            
        }
        
        $rules = array(
                [
                    "name" => "wp",
                    "hosts" => ["vip.123pan.cn", "rescdn.wuxivlog.cn"],
                    "regex" => [
                        "#EXT-X-DISCONTINUITY\\r*\\n*#EXTINF:20.840000,[\\s\\S]*?#EXT-X-DISCONTINUITY",
                        "#EXT-X-DISCONTINUITY\\r*\\n*#EXTINF:10.120000,[\\s\\S]*?#EXT-X-DISCONTINUITY",
                        "#EXTINF.*?\\s+.*?1o.*?\\.ts\\s+"
                    ],
                ],
                [
                    "name" => "索尼",
                    "hosts" => ["suonizy"],
                    "regex" => [
                        "#EXT-X-DISCONTINUITY\\r*\\n*#EXTINF:15.1666,[\\s\\S]*?#EXT-X-DISCONTINUITY",
                        "#EXT-X-DISCONTINUITY\\r*\\n*#EXTINF:15.2666,[\\s\\S]*?#EXT-X-DISCONTINUITY",
                        "#EXTINF.*?\\s+.*?1o.*?\\.ts\\s+"
                    ],
                ],
                [
                    "name" => "海外看",
                    "hosts" => ["haiwaikan"],
                    "regex" => ["8.1748", "10.0099", "10.3333"],
                ],
                [
                    "name" => "星星",
                    "hosts" => ["aws.ulivetv.net"],
                    "regex" => [
                        "#EXT-X-DISCONTINUITY\\r*\\n*#EXTINF:8,[\\s\\S]*?#EXT-X-DISCONTINUITY",
                        "#EXT-X-DISCONTINUITY\\r*\\n*#EXTINF:9,[\\s\\S]*?#EXT-X-DISCONTINUITY"
                    ],
                ],
                [
                    "name" => "农民",
                    "hosts" => ["toutiaovod.com"],
                    "regex" => ["video/tos/cn"],
                ],
                [
                    "name" => "hwk",
                    "hosts" => ["haiwaikan"],
                    "regex" => ["10.0099", "10.3333", "16.0599", "8.1748", "10.85"],
                ],
                [
                    "name" => "yqk",
                    "hosts" => ["yqk88"],
                    "regex" => ["18.4", "15.1666"],
                ],
                [
                    "name" => "sn",
                    "hosts" => ["suonizy"],
                    "regex" => ["15.1666", "15.2666"],
                ],
                [
                    "name" => "xx",
                    "hosts" => ["aws.ulivetv.net"],
                    "regex" => ["#EXT-X-DISCONTINUITY\\r*\\n*#EXTINF:8,[\\s\\S]*?#EXT-X-DISCONTINUITY"],
                ],
                [
                    "name" => "量子",
                    "hosts" => ["vip.lz", "v.cdnlz", "hd.lz"],
                    "regex" => [
                        "#EXT-X-DISCONTINUITY\\r*\\n*#EXTINF:6.433333,[\\s\\S]*?#EXT-X-DISCONTINUITY",
                        "#EXT-X-DISCONTINUITY\\r*\\n*#EXTINF:18.5333,[\\s\\S]*?#EXT-X-DISCONTINUITY",
                        "#EXTINF.*?\\s+.*?1o.*?\\.ts\\s+"
                    ],
                ],
                [
                    "name" => "非凡",
                    "hosts" => ["vip.ffzy", "hd.ffzy"],
                    "regex" => [
                        "#EXT-X-DISCONTINUITY\\r*\\n*#EXTINF:6.666667,[\\s\\S]*?#EXT-X-DISCONTINUITY",
                        "#EXT-X-DISCONTINUITY\\r*\\n*#EXTINF:25.0666,[\\s\\S]*?#EXT-X-DISCONTINUITY",
                        "#EXTINF.*?\\s+.*?1o.*?\\.ts\\s+"
                    ],
                ],
                [
                    "name" => "暴风",
                    "hosts" => ["bfzy", "s5.bfzycdn"],
                    "regex" => [
                        "#EXT-X-DISCONTINUITY\\r*\\n*#EXTINF:3,[\\s\\S]*?#EXT-X-DISCONTINUITY",
                        "#EXTINF.*?\\s+.*?1o.*?\\.ts\\s+"
                    ],
                ],
                [
                    "name" => "火山",
                    "hosts" => ["huoshan.com"],
                    "regex" => ["item_id="],
                ],
                [
                    "name" => "抖音",
                    "hosts" => ["douyin.com"],
                    "regex" => ["is_play_url="],
                ],
                [
                    "name" => "cl",
                    "hosts" => ["magnet"],
                    "regex" => ["最 新", "直 播", "更 新"],
                ],
        );
        
        $flags = ["youku","qq","QQ","iqiyi","qiyi","letv","sohu","tudou","pptv","PPTV","mgtv","ltnb","rx","SLYS4k","BYGA","BYGB","luanzi","dxzy","QEYSS","aliyun","AliS","122","chuangying","CL4K","xfyun","wuduzy","wasu","bilibili","renrenmi","xmm","xigua","m1905","funshion","优酷","芒果","腾讯","爱奇艺","奇艺","哔哩哔哩","哔哩","西瓜视频","腾讯视频","奇艺视频","优酷视频","芒果视频","乐视视频","FY","fy","FeiYun","feiyun","飞云"];
        
        $ads = ["iqiyi.hbuioo.com","vip.ffzyad.com","wan.51img1.com","https://lf1-cdn-tos.bytegoofy.com/obj/tos-cn-i-dy/455ccf9e8ae744378118e4bd289288dd","mimg.0c1q0l.cn","www.googletagmanager.com","www.google-analytics.com","mc.usihnbcq.cn","mg.g1mm3d.cn","mscs.svaeuzh.cn","cnzz.hhttm.top","tp.vinuxhome.com","cnzz.mmstat.com","www.baihuillq.com","s23.cnzz.com","z3.cnzz.com","c.cnzz.com","stj.v1vo.top","z12.cnzz.com","img.mosflower.cn","tips.gamevvip.com","ehwe.yhdtns.com","xdn.cqqc3.com","www.jixunkyy.cn","sp.chemacid.cn","hm.baidu.com","s9.cnzz.com","z6.cnzz.com","um.cavuc.com","mav.mavuz.com","wofwk.aoidf3.com","z5.cnzz.com","xc.hubeijieshikj.cn","tj.tianwenhu.com","xg.gars57.cn","k.jinxiuzhilv.com","cdn.bootcss.com","ppl.xunzhuo123.com","xomk.jiangjunmh.top","img.xunzhuo123.com","z1.cnzz.com","s13.cnzz.com","xg.huataisangao.cn","z7.cnzz.com","xg.huataisangao.cn","z2.cnzz.com","s96.cnzz.com","q11.cnzz.com","thy.dacedsfa.cn","xg.whsbpw.cn","s19.cnzz.com","z8.cnzz.com","s4.cnzz.com","f5w.as12df.top","ae01.alicdn.com","www.92424.cn","k.wudejia.com","vivovip.mmszxc.top","qiu.xixiqiu.com","cdnjs.hnfenxun.com","cms.qdwght.com"];
        
        $article = Article::type(2)->orderBy('id', 'desc')->first();
        
        $json = [
            "spider"    => Helpers::systemConfig()['spider'],
            "wallpaper"  => Helpers::systemConfig()['wallpaper_url'],
            "updateVer"  => 16,
            "updateDesc"  =>$article->title . "<br>" . $article->content . "<br>",
            "updateUrl"  => Helpers::systemConfig()['website_url'] . '/apk/update.apk',
            "lives"  => $liveConfig,
            "sites"  => $site,
            "parses"  => $parses,
            "rules"  => $rules,
            "flags"  => $flags,
            "ads"  => $ads,
        ];
        
        return response()->json($json, 200, [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_LINE_TERMINATORS);
    }
    
    // 显示频道
    public function getLive(Request $request)
    {
        // 定义需要检查的头信息
        $requiredHeaders = ['Android-Id', 'APP-Id'];

        // 检查请求头中是否包含所有指定的头信息
        foreach ($requiredHeaders as $header) {
            if (!$request->hasHeader($header)) {
                abort(403);
            }
        }
        $catecheck = Category::query()->where('type', 'default')->doesntExist();
    
        if ($catecheck) {
            return false;
        }
    
        $catedata = Category::query()->where('type', 'default')->where('enable', 1)->get();
    
        $data = $catedata->flatMap(function ($cate) {
            $categoryInfo = empty($cate['psw'])
                ? $cate['name'] . "," . '#genre#'
                : $cate['name'] . "_" . $cate['psw'] . "," . '#genre#';
    
            $channels = Channel::query()->where('category', $cate['name'])->get();
    
            $channelInfo = $channels->map(function ($channel) {
                return $channel['name'] . "," . $channel['url'];
            })->implode("\n");
    
            return [$categoryInfo, $channelInfo, "\n"];
        });
    
        return response($data->implode("\n"))->header('Content-Type', 'text/plain');
    }
    
    
    // 设备登录
    public function loginDevice(Request $request)
    {
        // 定义需要检查的头信息
        $requiredHeaders = ['Android-Id', 'DeviceModel', 'UUID'];
        
        // 检查请求头中是否包含所有指定的头信息
        foreach ($requiredHeaders as $header) {
            if (!$request->hasHeader($header)) {
                abort(403);
            }
        }
        
        // 获取请求头的值
        $androidId = $request->header('Android-Id');
        $deviceModel = $request->header('DeviceModel');
        $uuid = $request->header('UUID');
    
        // 验证设备型号是否存在
        if (empty($deviceModel)) {
            abort(403);
        }
        
        // 验证 Android ID 是否符合格式
        $androidIdPattern = '/^[a-f\d]{16}$/i';
        if (!preg_match($androidIdPattern, $androidId)) {
            abort(403);
        }
        
        // 验证 UUID 是否符合条件，这里使用正则表达式
        $uuidPattern = '/^[0-9a-fA-F]{8}-[0-9a-fA-F]{4}-4[0-9a-fA-F]{3}-[89abAB][0-9a-fA-F]{3}-[0-9a-fA-F]{12}$/';
        if (!preg_match($uuidPattern, $uuid)) {
            abort(403);
        }
        
        $device_uuid = Devices::query()->where('appuser_uuid', $uuid)->first();
        $device_aid = Devices::query()->where('android_id', $androidId)->first();
        $api_url = Helpers::systemConfig()['website_url'] . '/api/getJson';
        
        if ($request->isMethod('POST')) {
            
            // 表单验证规则
            $rules = ['username' => 'required','password' => 'required'];
        
            // 自定义验证错误信息
            $customMessages = ['username.required' => '请输入用户名','password.required' => '请输入密码'];
        
            // 创建一个 Validator 实例
            $validator = Validator::make($request->all(), $rules, $customMessages);
        
            // 检查验证结果
            if ($validator->fails()) {
                // 返回 JSON 错误信息
                return response()->json(['status' => 'fail','message' => $validator->errors()->first()]);
            }
            
            // 验证账号并创建会话
            if (!Auth::attempt(['username' => $request->username, 'password' => $request->password], $request->remember)) {
                return response()->json(['status' => 'fail','message' => '用户名或密码错误']);
            }

            // 校验普通用户账号状态
            if (Auth::user()->status < 0) {
                Auth::logout(); // 强制销毁会话，因为Auth::attempt的时候会产生会话
                return response()->json(['status' => 'fail','message' => '账号已禁用']);
            }

            // 写入登录日志
            $this->addUserLoginLog(Auth::user()->id, Helpers::getClientIp());

            // 更新登录信息
            User::uid()->update(['last_login' => time()]);
            
            if ($device_uuid === null) {
                
                if ($device_aid != null) {
                    // 设备已存在
                    $device_aid->update(['user_id' => Auth::user()->id, 'appuser_uuid' => $uuid]);
                    return Response::json(['status' => 'success']);
                } else {
                    // 设备不存在，用户已登录，更新设备信息
                    Devices::create(['user_id' => Auth::user()->id, 'android_id' => $androidId, 'model' => $deviceModel, 'appuser_uuid' => $uuid]);
                    return Response::json(['status' => 'success']);
                }
                
            } else {
                
                // 存在未登录UUID
                if ($device_uuid->user_id == 0) {
                    if ($device_aid != null) {
                        // 设备已存在
                        $device_aid->update(['user_id' => Auth::user()->id, 'appuser_uuid' => $uuid]);
                        return Response::json(['status' => 'success']);
                    } else {
                        // 设备不存在，用户已登录，更新设备信息
                        $device_uuid->update(['user_id' => Auth::user()->id, 'android_id' => $androidId, 'model' => $deviceModel]);
                        return Response::json(['status' => 'success']);
                    }
                }
                    
                return Response::json(['status' => 'unknown data']);
            }
                
        } else {
            
            if ($device_uuid === null) {
                return Response::json(['status' => 'needLogin']);
            } else {
                
                // 存在未登录UUID
                if ($device_uuid->user_id == 0) {
                    return Response::json(['status' => 'scanCode']);
                }
            
                if ($device_uuid->user_id > 0) {
                    
                    if ($device_aid != null && $device_aid->appuser_uuid != $device_uuid->appuser_uuid) {
                        // 设备已存在
                        $device_uuid->delete();
                        $device_aid->update(['appuser_uuid' => $uuid]);
                    } else {
                        // 设备不存在，用户已登录，更新设备信息
                        $device_uuid->update(['android_id' => $androidId, 'model' => $deviceModel]);
                    }
                    
                    // 更新登录信息
                    $device_aid->user->update(['last_login' => time()]);
                    $device_aid->update(['updated_at' => date('Y-m-d H:i:s')]);
                    
                    // 写入登录日志
                    $this->addUserLoginLog($device_aid->user_id, Helpers::getClientIp());
                    
                    // 获取用户信息和IP信息
                    $user_info = $this->getUserInfo($device_aid->user_id, Helpers::getClientIp());
                    
                    $login_data = [
                        'apiUrl' => $api_url,
                        'userInfo' => $user_info
                    ];
                    
                    return Response::json(['status' => 'logined', 'data' => json_encode($login_data)]);
                }
                    
                return Response::json(['status' => 'unknown data']);
            }
            
        }
    }
    
    // 记录播放历史和个人收藏
    public function userRecordData(Request $request)
    {
        
        // 获取请求头的值
        $uuid = $request->header('UUID');
        
        // 验证 UUID 是否符合条件，这里使用正则表达式
        $uuidPattern = '/^[0-9a-fA-F]{8}-[0-9a-fA-F]{4}-4[0-9a-fA-F]{3}-[89abAB][0-9a-fA-F]{3}-[0-9a-fA-F]{12}$/';
        if (!preg_match($uuidPattern, $uuid)) {
            abort(403);
        }
        
        $device_uuid = Devices::query()->where('appuser_uuid', $uuid)->first();
        
        if ($request->isMethod('POST')) {
            
            $func = $request->func;
            $data = $request->data;
            
            if ($func == 'Collect') {
                $device_uuid->user->update(['collect' => $data]);
                return Response::json(['status' => 'success', 'message' => '视频收藏已同步']);
            } else {
                $device_uuid->user->update(['history' => $data]);
                return Response::json(['status' => 'success', 'message' => '播放历史已同步']);
            }
            
        } else {
            $device_uuid = Devices::query()->where('appuser_uuid', $uuid)->first();
            return Response::json(['status' => 'success', 'collect' => $device_uuid->user->collect, 'history' => $device_uuid->user->history]);
        }
    }
    
    /**
     * 获取用户信息和IP信息
     *
     * @param string $userId 用户ID
     * @param string $ip     IP地址
     */
    private function getUserInfo($userId, $ip)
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
        
        $user = User::query()->where("id", $userId)->first();
        // 将数据保存到一个关联数组中
        $data = [
            'username' => $user->username,
            'enable_time' => $user->enable_time,
            'expire_time' => $user->expire_time,
            'clientIp' => $ip,
            'clientArea' => $ipInfo['area'] ?? ''
        ];
        
        return json_encode($data);
        
    }

    
    // 关于
    public function aboutPage(Request $request)
    {
        $article = Article::type(2)->orderBy('id', 'desc')->get();
        $updateDesc = '';

        foreach ($article as $updateDocs) {
            $updateDesc .= $updateDocs->title . "<br><br>"; // 添加标题到内容开头
            $updateDesc .= $updateDocs->content . "<br>"; // 添加内容
        }
        
        $view['info'] = $updateDesc;

        return Response::view('api.about', $view);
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

    // EPG接口（未实现）
    public function epg(Request $request)
    {
        return response()->json(
            ['epg_data' => []],
            200,
            [],
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_LINE_TERMINATORS
        );
    }

}
