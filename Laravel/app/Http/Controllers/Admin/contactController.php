<?php

namespace App\Http\Controllers\Admin;

use App\Components\Helpers;
use App\Models\Contact;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Mail\contactReply;
use Auth;
use Mail;
use Response;

/**
 * 客服功能控制器
 *
 * Class contactController
 *
 * @package App\Http\Controllers
 */
class contactController extends Controller
{
    protected static $systemConfig;

    function __construct()
    {
        self::$systemConfig = Helpers::systemConfig();
    }


    // 工单列表
    public function contactList(Request $request)
    {
        $view['contact'] = Contact::query()->first();
        $view['contactList'] = Contact::query()->orderBy('updated_at', 'desc')->groupBy('user_id')->paginate(10);

        return Response::view('admin.contact.contactList', $view);
    }

    // 回复工单
    public function contactReply(Request $request)
    {
        $id = $request->input('id');

        if ($request->isMethod('POST')) {
            $content = clean($request->input('content'));
            $content = str_replace("eval", "", str_replace("atob", "", $content));
            $content = substr($content, 0, 300);

            $obj = new Contact();
            $obj->user_id = $id;
            $obj->reply_id = Auth::user()->id;
            $obj->content = $content;
            $obj->save();
            
            Contact::query()->where('user_id', $id)->update(['updated_at' => date('Y-m-d H:i:s', time())]);

            if ($obj->id) {
                $ticket = Contact::query()->with(['user'])->where('user_id', $id)->first();

                $title = "客服回复提醒";
                $content = "管理员回复内容：【" . $content . "】";

                // 发通知邮件
                if (!Auth::user()->is_admin) {
                    if (self::$systemConfig['crash_warning_email']) {
                        $logId = Helpers::addEmailLog(self::$systemConfig['crash_warning_email'], $title, $content);
                        Mail::to(self::$systemConfig['crash_warning_email'])->send(new contactReply($logId, $title, $content));
                    }
                } else {
                    $logId = Helpers::addEmailLog($ticket->user->username, $title, $content);
                    Mail::to($ticket->user->username)->send(new contactReply($logId, $title, $content));
                }

                return Response::json(['status' => 'success', 'data' => '', 'message' => '回复成功']);
            } else {
                return Response::json(['status' => 'fail', 'data' => '', 'message' => '回复失败']);
            }
        } else {
            $view['user_id'] = $id;
            $view['replyList'] = Contact::query()->where('user_id', $id)->with('user')->orderBy('id', 'desc')->paginate(10);
            return Response::view('admin.contact.contactReply', $view);
        }
    }

}
