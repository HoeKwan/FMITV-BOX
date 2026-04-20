@extends('emails.layouts')
@section('content')
    <tr>
        <td>
            <p style="font-size: 14px; color: rgb(51, 51, 51); line-height: 24px; margin: 6px 0px 0px; overflow-wrap: break-word; word-break: break-all;">
                <span style="font-size: 14px;">请重设您的{{\App\Components\Helpers::systemConfig()['website_name']}}密码：</span>
                <br><br>
                <p style="font-size:14px;color: rgb(0, 164, 255);"><a href="{{$resetPasswordUrl}}" style="padding:6px 20px;background: rgb(0, 164, 255);border-radius:2px;color:#fff;text-decoration:none;font-weight: bold;" target="_blank">重设密码</a>（30分钟内有效）</p>
                <br>
                <p style="line-height: 24px; margin: 0px;">
                    <span style="color: rgb(51, 51, 51); font-size: 14px;">若点击无效，请复制下方网页地址到浏览器地址栏中打开：</span>
                    <a style="color: rgb(174, 187, 204);text-decoration:none;" href="{{$resetPasswordUrl}}" target="_blank">{{$resetPasswordUrl}}</a>
                </p>
                <br><br>
                <p style="line-height: 24px; margin: 0px;">
                    <span style="font-weight: bold; color: rgb(51, 51, 51); font-size: 14px;">说明：</span>
                </p>
                <p style="font-size: 14px; color: rgb(51, 51, 51); line-height: 24px; margin: 6px 0px 0px; overflow-wrap: break-word; word-break: break-all;">
                    <span style="font-size: 14px;">如果您有任何疑问，您可发送E-Mail至&nbsp;<a style="color: rgb(0, 164, 255);font-size: 15px;text-decoration:none;" href="mailto:vnet_admin@luo2888.cn">vnet_admin@luo2888.cn</a></span>
                </p>
            </p>
            <br>
        </td>
    </tr>
@endsection