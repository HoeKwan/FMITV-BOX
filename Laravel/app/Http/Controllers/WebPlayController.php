<?php

namespace App\Http\Controllers;

use App\Components\Helpers;
use App\Components\Curl;
use App\Models\Category;
use App\Models\Channel;
use Illuminate\Http\Request;
use Response;
use Log;

/**
 * 网页直播控制器
 *
 * Class channelController
 *
 * @package App\Http\Controllers
 */
class WebPlayController extends Controller

{
    protected static $systemConfig;

    function __construct()
    {
        self::$systemConfig = Helpers::systemConfig();
    }

    // 直播列表
    public function liveList(Request $request)
    {
        $view['category'] = Category::query()->where('type', 'web')->where('enable', '1')->orderBy('id', 'asc')->get();
        $view['channels'] = Channel::query()->orderBy('id', 'asc')->get();
        return response()->view('user.webplay.liveList', $view);
    }

    // 直播
    public function livePlay(Request $request)
    {
        $category = $request->route('cate');
        $name = $request->route('channel');
        $currentTime = time();
        
        // 验证参数是否存在
        if (empty($category) || empty($name)) {
            return redirect('/liveList');
        }
        
        // 获取频道数据
        $channels = Channel::where('category', $category)->orderBy('id')->get();
        $channel = $channels->where('name', $name)->first();
        
        // 验证频道是否存在
        if (!$channel) {
            return redirect('/liveList');
        }
        
        $playurls = $channels->where('name', $name)->map(function ($item, $key) {
            $urlParts = explode('$', $item['url']);
            return [
                'id' => $item['id'],
                'name' => count($urlParts) > 1 ? $urlParts[1] : '线路' . ($key + 1),
                'url' => $urlParts[0]
            ];
        })->values();
        
        // 获取完整的EPG数据
        $epgResponse = [];
        $url = strtr(Helpers::systemConfig()['live_epg_url'], [
            '{date}' => '',
            '{name}' => urlencode($name)
        ]);
        
        $context = stream_context_create(['http' => ['timeout' => 5]]);
        $response = @file_get_contents($url, false, $context);
        
        if ($response) {
            $epgResponse = json_decode($response, true) ?? [];
        }
    
        $epgData = $epgResponse['epg_data'] ?? [];
        $epgDate = $epgResponse['date'] ?? date('Y-m-d');
        $playingProgram = ["start" => "0:00", "end" => "0:00", "title" => "精彩节目"];
        
        foreach ($epgData as $program) {
            $start = strtotime($epgDate . ' ' . $program['start']);
            $end = strtotime($epgDate . ' ' . $program['end']);
            if ($currentTime >= $start && $currentTime <= $end) $playingProgram = $program;
        }
    
        return view('user.webplay.livePlay', [
            'category' => $category,
            'channel' => $channel,
            'channels' => $channels,
            'playurls' => $playurls,
            'allPrograms' => $epgData,
            'playingProgram' => $playingProgram
        ]);
    }
}
