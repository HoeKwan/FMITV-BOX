<?php

namespace App\Http\Controllers\Admin;

use App\Components\Helpers;
use App\Models\Article;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Session;
use Response;

/**
 * 文章功能控制器
 *
 * Class articleController
 *
 * @package App\Http\Controllers
 */
class articleController extends Controller
{
    protected static $systemConfig;

    function __construct()
    {
        self::$systemConfig = Helpers::systemConfig();
    }


    // 文章
    public function article(Request $request)
    {
        $view['info'] = Article::query()->findOrFail($request->id);

        return Response::view('admin.article.article', $view);
    }


    // 文章列表
    public function articleList(Request $request)
    {
        $view['list'] = Article::query()->orderBy('id', 'desc')->paginate(15)->appends($request->except('page'));

        return Response::view('admin.article.articleList', $view);
    }

    // 添加文章
    public function addArticle(Request $request)
    {
        if ($request->isMethod('POST')) {

            $article = new Article();
            $article->title = $request->get('title');
            $article->type = $request->get('type', 1);
            $article->content = $request->get('content');
            $article->save();

            if ($article->id) {
                Session::flash('successMsg', '添加成功');
            } else {
                Session::flash('errorMsg', '添加失败');
            }

            return Response::json(['status' => 'success', 'data' => '', 'message' => '添加成功']);
        } else {
            return Response::view('admin.article.addArticle');
        }
    }

    // 编辑文章
    public function editArticle(Request $request)
    {
        $id = $request->get('id');

        if ($request->isMethod('POST')) {
            $title = $request->get('title');
            $type = $request->get('type');
            $content = $request->get('content');

            $data = [
                'type'    => $type,
                'title'   => $title,
                'content' => $content
            ];

            $ret = Article::query()->where('id', $id)->update($data);
            if ($ret) {
                Session::flash('successMsg', '编辑成功');
            } else {
                Session::flash('errorMsg', '编辑失败');
            }

            return Response::json(['status' => 'success', 'data' => '', 'message' => '修改成功']);
        } else {
            $view['article'] = Article::query()->where('id', $id)->first();

            return Response::view('admin.article.editArticle', $view);
        }
    }

    // 删除文章
    public function delArticle(Request $request)
    {
        $id = $request->get('id');

        $ret = Article::query()->where('id', $id)->delete();
        if ($ret) {
            return Response::json(['status' => 'success', 'data' => '', 'message' => '删除成功']);
        } else {
            return Response::json(['status' => 'fail', 'data' => '', 'message' => '删除失败']);
        }
    }

}
