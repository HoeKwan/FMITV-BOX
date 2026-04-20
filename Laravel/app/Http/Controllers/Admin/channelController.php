<?php

namespace App\Http\Controllers\Admin;

use App\Components\Helpers;
use App\Models\Category;
use App\Models\Channel;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use Log;
use Response;

/**
 * 频道控制器
 *
 * Class channelController
 *
 * @package App\Http\Controllers
 */
class channelController extends Controller
{
    protected static $systemConfig;

    function __construct()
    {
        self::$systemConfig = Helpers::systemConfig();
    }


    // 增加频道列表
    public function addChannelList($cname, $srclist)
    {
        $totalDuplicatesRemoved = 0; // 用于统计移除的重复值数量

        if (!empty($srclist && $cname)) {
            DB::beginTransaction();
    
            Channel::query()->where('category', $cname)->delete();
    
            $rows = explode("\n", $srclist);
            $rows = preg_replace('# ,#', ',', $rows);
            $rows = preg_replace('#\r#', '', $rows);
            $rows = preg_replace('/\#genre\#/', '', $rows);
    
            $uniqueUrls = []; // 用于记录每一项后面的链接是否已经出现过
    
            foreach ($rows as $row) {
                if (strpos($row, ',') !== false) {
                    $ipos = strpos($row, ',');
                    $channelname = substr($row, 0, $ipos);
                    $url = substr($row, $ipos + 1);
    
                    // 额外的处理步骤
                    $url = str_replace("\"", "", $url);
                    $url = str_replace("\'", "", $url);
                    $url = str_replace("}", "", $url);
                    $url = str_replace("{", "", $url);
    
                    if (!isset($uniqueUrls[$url])) {
                        $uniqueUrls[$url] = true; // 记录该项后面的链接已经出现过
                        Channel::create([
                            'category' => $cname,
                            'name' => $channelname,
                            'url' => $url,
                        ]);
                    } else {
                        $totalDuplicatesRemoved++; // 记录移除的重复值数量
                    }
                }
            }
    
            DB::commit();
            // 返回总共移除的重复值数量
            return $totalDuplicatesRemoved;
        }
        
        return -1;
    }
    
    // 对分类进行重新排序
    public function sortId($categorytype)
    {
        if ($categorytype == 'web') {
            $numCount = 1;
        } else if ($categorytype == 'default') {
            $numCount = 100;
        }
        $category = Category::query()->where('type', $categorytype)->orderBy('id', 'asc')->get();
        foreach ($category as $cate) {
            $name = $cate['name'];
            Category::query()->where('name', $name)->update(['id' => $numCount]);
            unset($name);
            $numCount++;
        }
    } 
    
    // 频道列表
    public function ChannelList(Request $request)
    {
        if ($request->isMethod('POST')) {
            $operation = $request->input('operation');
            $categoryType = $request->input('categorytype');
            $category = $request->input('category');
            $category0 = $request->input('category0');
            $cpass = $request->input('cpass');
    
            switch ($operation) {
                case 'add':
                    // 增加分类
                    if ($category == "") {
                        return response()->json(['status' => 'fail', 'message' => '类别名称不能为空！']);
                    } else {
                        $maxId = Category::query()->where('type', $categoryType)->max('id');
                        $numCount = $maxId + 1;
                        $categoryName = Category::query()->where('name', $category)->doesntExist();
                        
                        if ($categoryName) {
                            $cate = new Category();
                            $cate->id = $numCount;
                            $cate->name = $category;
                            $cate->psw = $cpass;
                            $cate->type = $categoryType;
                            $cate->save();
                            $this->sortId($categoryType);
                            return response()->json(['status' => 'success', 'message' => '增加类别' . $category . '成功！']);
                        } else {
                            return response()->json(['status' => 'fail', 'message' => '类别名称已存在！']);
                        }
                    }
                    break;
    
                case 'del':
                    // 删除分类
                    if ($category == "") {
                        return response()->json(['status' => 'fail', 'message' => '类别名称不能为空！']);
                    } else {
                        Category::query()->where('name', $category)->delete();
                        Channel::query()->where('category', $category)->delete();
                        $this->sortId($categoryType);
                        return response()->json(['status' => 'success', 'message' => $category . '删除成功！']);
                    }
                    break;
    
                case 'edit':
                    // 编辑分类
                    if ($category == "") {
                        return response()->json(['status' => 'fail', 'message' => '类别名称不能为空！']);
                    } else {
                        Category::query()->where('name', $category0)->update(['name' => $category]);
                        Category::query()->where('name', $category)->update(['psw' => $cpass]);
                        Channel::query()->where('category', $category0)->update(['category' => $category]);
                        $this->sortId($categoryType);
                        return response()->json(['status' => 'success', 'message' => $category . '修改成功！']);
                    }
                    break;
    
                case 'top':
                    // 置顶分类
                    if ($category == "") {
                        return response()->json(['status' => 'fail', 'message' => '类别名称不能为空！']);
                    } else {
                        $minId = Category::query()->where('type', $categoryType)->min('id');
                        $id = Category::query()->where('name', $category)->pluck('id');
                        
                        if ($id[0] != $minId) {
                            Category::query()->where('type', $categoryType)->orderBy('id', 'desc')->increment('id');
                            Category::query()->where('name', $category)->update(['id' => $minId]);
                            $this->sortId($categoryType);
                            return response()->json(['status' => 'success', 'message' => $category . '置顶成功！']);
                        } else {
                            return response()->json(['status' => 'fail', 'message' => '已经是最顶了！']);
                        }
                    }
                    break;
    
                case 'up':
                    // 上移分类
                    if ($category == "") {
                        return response()->json(['status' => 'fail', 'message' => '类别名称不能为空！']);
                    } else {
                        $minId = Category::query()->where('type', $categoryType)->min('id');
                        $id = Category::query()->where('name', $category)->pluck('id');
                        $preId = $id[0] - 1;
                        
                        if ($preId >= $minId) {
                            Category::query()->where('name', $category)->update(['id' => 1000]);
                            Category::query()->where('id', $preId)->update(['id' => $preId + 1]);
                            Category::query()->where('id', 1000)->update(['id' => $preId]);
                            return response()->json(['status' => 'success', 'message' => $category . '上移成功！']);
                        } else {
                            return response()->json(['status' => 'fail', 'message' => '已经上移到最顶了！']);
                        }
                    }
                    break;
    
                case 'down':
                    // 下移分类
                    if ($category == "") {
                        return response()->json(['status' => 'fail', 'message' => '类别名称不能为空！']);
                    } else {
                        $maxId = Category::query()->where('type', $categoryType)->max('id');
                        $id = Category::query()->where('name', $category)->pluck('id');
                        $nextId = $id[0] + 1;
                        
                        if ($nextId <= $maxId) {
                            Category::query()->where('name', $category)->update(['id' => 1000]);
                            Category::query()->where('id', $nextId)->update(['id' => $nextId - 1]);
                            Category::query()->where('id', 1000)->update(['id' => $nextId]);
                            return response()->json(['status' => 'success', 'message' => $category . '下移成功！']);
                        } else {
                            return response()->json(['status' => 'fail', 'message' => '已经下移到最底了！']);
                        }
                    }
                    break;
    
                case 'checkcate':
                    // 分类开关
                    $status = $request->input('status');
                    $showIndex = Category::query()->where('type', $categoryType)->where('id', $category)->pluck('name');
                    
                    if ($status == 'false') {
                        Category::query()->where('type', $categoryType)->where('id', $category)->update(['enable' => 0]);
                        return response()->json(['status' => 'success', 'showindex' => $showIndex[0], 'message' => $showIndex[0] . '关闭成功！']);
                    } else {
                        Category::query()->where('type', $categoryType)->where('id', $category)->update(['enable' => 1]);
                        return response()->json(['status' => 'success', 'showindex' => $showIndex[0], 'message' => $showIndex[0] . '打开成功！']);
                    }
                    break;
    
                case 'srclist':
                    // 修改频道列表
                    $cname = $request->input('category');
                    $srcList = $request->input('srclist');
                    $showIndex = $request->input('showindex');
                    $substr = $request->input('substr');
                    $replaceStr = $request->input('replacestr');
                    
                    if ($substr != "" && $replaceStr != "") {
                        $srcList = preg_replace('#' . $substr . '#', $replaceStr, $srcList);
                    }
                    
                    $listreturn = $this->addChannelList($cname, $srcList);
                    
                    if ($listreturn != -1) {
                        return response()->json(['status' => 'success', 'showindex' => $showIndex, 'message' => '保存成功！有' . $listreturn . '个重复节目源！']);
                    }
                    
                    unset($srcList);
                    break;
    
                default:
                    return '<script type="text/javascript">window.location.href="/admin/ChannelList?type=' . $request->input('type') . '";</script>';
                    break;
            }
        } else {
            $type = $request->input('type');
            $this->sortId($type);
            $view['categorytype'] = $type;
            $view['category'] = Category::query()->where('type', $type)->orderBy('id', 'asc')->get();
            return response()->view('admin.channelList', $view);
        }
    }

    // 显示频道
    public function showChannel(Request $request)
    {
        $category = $request->input('category');
    
        $data = Channel::query()->where('category', $category)->doesntExist();
    
        if ($data) {
            return false;
        }
    
        $channels = Channel::query()->where('category', $category)->get();
        
        $channelInfo = $channels->map(function ($channel) {
            return $channel['name'] . "," . $channel['url'];
        })->implode("\n");
    
        return $channelInfo;
    }
}
