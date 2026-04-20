@extends('emails.layouts')
@section('content')
    <tr>
        <td>
            <p style="font-size: 14px; color: rgb(51, 51, 51); line-height: 24px; margin: 6px 0px 0px; overflow-wrap: break-word; word-break: break-all;">
                <span style="font-size: 14px;">{!! $title !!}</span>
                <br><br>
                <p style="line-height: 24px; margin: 0px;">
                    <span style="color: rgb(51, 51, 51); font-size: 14px;">{!! $content !!}</span>
                </p>
                <br><br>
                <p style="line-height: 24px; margin: 0px;">
                    <span style="font-weight: bold; color: rgb(51, 51, 51); font-size: 14px;">说明：</span>
                </p>
                <p style="font-size: 14px; color: rgb(51, 51, 51); line-height: 24px; margin: 6px 0px 0px; overflow-wrap: break-word; word-break: break-all;">
                    <span style="font-size: 14px;">如果您有任何疑问，请在本站点击&nbsp;<a style="color: rgb(0, 164, 255);font-size: 15px;text-decoration:none;" href="{{\App\Components\Helpers::systemConfig()['website_url']}}/contact">联系客服</a></span>
                </p>
            </p>
            <br>
        </td>
    </tr>
@endsection