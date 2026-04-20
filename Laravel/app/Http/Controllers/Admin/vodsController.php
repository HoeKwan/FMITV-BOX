<?php

namespace App\Http\Controllers\Admin;

use App\Components\Helpers;
use App\Models\Parses;
use App\Models\Sites;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Session;
use Response;
use DB;

/**
 * 点播控制器
 *
 * Class sitesController
 *
 * @package App\Http\Controllers
 */
class vodsController extends Controller
{
    protected static $systemConfig;

    function __construct()
    {
        self::$systemConfig = Helpers::systemConfig();
    }

    // 重新排序
    private function sortSite()
    {
        $sites = Sites::orderBy('id', 'asc')->get();

        foreach ($sites as $key => $site) {
            $site->update(['id' => $key + 1]);
        }
    } 

    // 站点列表
    public function sitesList(Request $request)
    {
        $view['list'] = Sites::query()->orderBy('id', 'asc')->paginate(15)->appends($request->except('page'));

        return Response::view('admin.vods.sitesList', $view);
    }

    // 添加站点
    public function addSite(Request $request)
    {
        if ($request->isMethod('POST')) {

            $site = new Sites();
            $site->site = $request->get('site');
            $site->name = $request->get('name');
            $site->api = $request->get('api');
            $site->type = $request->get('type', 3);
            $site->sort = $request->get('sort', 0);
            $site->searchable = $request->get('searchable', 0);
            $site->quickSearch = $request->get('quickSearch', 0);
            $site->filterable = $request->get('filterable', 0);
            $site->changeable = $request->get('changeable', 0);
            $site->playUrl = $request->get('playUrl');
            $site->jar = $request->get('jar');
            $site->ext = $request->get('ext');
            $site->categories = $request->get('categories');
            $site->save();

            if ($site->id) {
                Session::flash('successMsg', '添加成功');
            } else {
                Session::flash('errorMsg', '添加失败');
            }
            
            $this->sortSite();

            return Response::json(['status' => 'success', 'data' => '', 'message' => '添加成功']);
        } else {
            return Response::view('admin.vods.addSite');
        }
    }

    // 编辑站点
    public function editSite(Request $request)
    {
        $id = $request->get('id');

        if ($request->isMethod('POST')) {
            $site = $request->get('site');
            $name = $request->get('name');
            $api = $request->get('api');
            $type = $request->get('type', 3);
            $sort = $request->get('sort', 0);
            $searchable = $request->get('searchable', 0);
            $quickSearch = $request->get('quickSearch', 0);
            $filterable = $request->get('filterable', 0);
            $changeable = $request->get('changeable', 0);
            $ext = $request->get('ext');
            $playUrl = $request->get('playUrl');
            $jar = $request->get('jar');
            $categories = $request->get('categories');

            $data = [
                "site" => $site,
                "name" => $name,
                "type" => $type,
                "api" => $api,
                "sort" => $sort,
                "searchable" => $searchable,
                "quickSearch" => $quickSearch,
                "filterable" => $filterable,
                "playUrl" => $playUrl,
                "jar" => $jar,
                "categories" => $categories,
                "ext" => $ext
            ];
            
            $ret = Sites::query()->where('id', $id)->update($data);
            if ($ret) {
                Session::flash('successMsg', '编辑成功');
            } else {
                Session::flash('errorMsg', '编辑失败');
            }

            return Response::json(['status' => 'success', 'data' => '', 'message' => '修改成功']);
        } else {
            $view['site'] = Sites::query()->where('id', $id)->first();
            return Response::view('admin.vods.editSite', $view);
        }
    }


    // 导入站点
    public function importSite(Request $request)
    {
        $jsonData = $request->get('jsonData');
        
        // 将JSON解析为PHP数组
        $decodedData = json_decode('[' . $jsonData . ']', true);
        
        // 遍历数组并更新数据库
        foreach ($decodedData as $data) {
            $site = new Sites();
            $site->site = $data['key'];
            $site->name = $data['name'];
            $site->api = $data['api'];
            $site->type = $data['type'];
            $site->sort = 1;
            $site->searchable = isset($data['searchable']) ? $data['searchable'] : '0';
            $site->quickSearch = isset($data['quickSearch']) ? $data['quickSearch'] : '0';
            $site->filterable = isset($data['filterable']) ? $data['filterable'] : '0';
            $site->changeable = isset($data['changeable']) ? $data['changeable'] : '0';
            $site->playUrl = isset($data['playUrl']) ? $data['playUrl'] : null;
            $site->jar = isset($data['jar']) ? $data['jar'] : null;
            if (isset($data['ext'])) {
                if (is_array($data['ext'])) {
                    $site->ext = json_encode($data['ext'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
                } else {
                    $site->ext = $data['ext'];
                }
            } else {
                $site->ext = null;
            }
            if (isset($data['categories'])) {
                if (is_array($data['categories'])) {
                    $site->categories = json_encode($data['categories'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
                } else {
                    $site->categories = $data['categories'];
                }
            } else {
                $site->categories = null;
            }
            $site->save();
        }
        
        $this->sortSite();
        
        return Response::json(['status' => 'success', 'data' => '', 'message' => '添加成功']);
        
    }
    
    // 删除站点
    public function delSite(Request $request)
    {
        $id = $request->get('id');

        $ret = Sites::query()->where('id', $id)->delete();
        $this->sortSite();
        if ($ret) {
            return Response::json(['status' => 'success', 'data' => '', 'message' => '删除成功']);
        } else {
            return Response::json(['status' => 'fail', 'data' => '', 'message' => '删除失败']);
        }
    }

    // 重新排序
    private function sortParses()
    {
        $parses = Parses::orderBy('id', 'asc')->get();

        foreach ($parses as $key => $parse) {
            $parse->update(['id' => $key + 1]);
        }
    } 

    // 站点列表
    public function parsesList(Request $request)
    {
        $view['list'] = Parses::query()->orderBy('id', 'asc')->paginate(15)->appends($request->except('page'));

        return Response::view('admin.vods.parsesList', $view);
    }

    // 添加站点
    public function addParse(Request $request)
    {
        if ($request->isMethod('POST')) {

            $parse = new Parses();
            $parse->name = $request->get('name');
            $parse->type = $request->get('type', 0);
            $parse->sort = $request->get('sort', 0);
            $parse->url = $request->get('url');
            $parse->flags = $request->get('flags');
            $parse->useragent = $request->get('useragent');
            $parse->save();

            if ($parse->id) {
                Session::flash('successMsg', '添加成功');
            } else {
                Session::flash('errorMsg', '添加失败');
            }
            
            $this->sortParses();

            return Response::json(['status' => 'success', 'data' => '', 'message' => '添加成功']);
        } else {
            return Response::view('admin.vods.addParse');
        }
    }

    // 编辑站点
    public function editParse(Request $request)
    {
        $id = $request->get('id');

        if ($request->isMethod('POST')) {
            $name = $request->get('name');
            $type = $request->get('type', 0);
            $sort = $request->get('sort', 0);
            $url = $request->get('url');
            $flags = $request->get('flags');
            $useragent = $request->get('useragent');

            $data = [
                "name" => $name,
                "type" => $type,
                "sort" => $sort,
                "url" => $url,
                "flags" => $flags,
                "useragent" => $useragent
            ];
            
            $ret = Parses::query()->where('id', $id)->update($data);
            if ($ret) {
                Session::flash('successMsg', '编辑成功');
            } else {
                Session::flash('errorMsg', '编辑失败');
            }

            return Response::json(['status' => 'success', 'data' => '', 'message' => '修改成功']);
        } else {
            $view['parse'] = Parses::query()->where('id', $id)->first();
            return Response::view('admin.vods.editParse', $view);
        }
    }


    // 导入站点
    public function importParse(Request $request)
    {
        $jsonData = $request->get('jsonData');
        
        // 将JSON解析为PHP数组
        $decodedData = json_decode('[' . $jsonData . ']', true);
        
        // 遍历数组并更新数据库
        foreach ($decodedData as $data) {
            $parse = new Parses();
            $parse->name = $data['name'];
            $parse->type = $data['type'];
            $parse->url = $data['url'];
            $parse->sort = 0;
            if (isset($data['ext']) && is_array($data['ext'])) {
                $extData = $data['ext'];
                $parse->flags = json_encode($extData['flag'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
                $parse->useragent = isset($extData['header']['User-Agent']) ? $extData['header']['User-Agent'] : null;
            } else {
                $parse->flags = null;
                $parse->useragent = null;
            }
            $parse->save();
        }
        
        $this->sortParses();
        
        return Response::json(['status' => 'success', 'data' => '', 'message' => '导入成功']);
        
    }
    
    // 删除站点
    public function delParse(Request $request)
    {
        $id = $request->get('id');

        $ret = Parses::query()->where('id', $id)->delete();
        $this->sortParses();
        if ($ret) {
            return Response::json(['status' => 'success', 'data' => '', 'message' => '删除成功']);
        } else {
            return Response::json(['status' => 'fail', 'data' => '', 'message' => '删除失败']);
        }
    }
}
