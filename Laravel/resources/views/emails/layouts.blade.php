<!DOCTYPE html>
    <html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    </head>
    <body>
        <div style="position:relative;font-size:14px;padding:15px 15px 10px 15px;*padding:15px 15px 0 15px;overflow:visible;font-size: 14px;line-height:170%;min-height:100px;_height:100px;">
            <div style="width:660px; margin:0 auto; background-color:#fff;  border-radius:4px; box-shadow: 0 2px 7px 0 rgba(5,34,97,0.10); overflow: hidden; font-family: 'helvetica neue',PingFangSC-Light,arial,'hiragino sans gb','microsoft yahei ui','microsoft yahei',simsun,sans-serif;">
                <table border="0" cellpadding="0" cellspacing="0" style="border-collapse:collapse;">
                    <tbody>
                        <tr>
                            <td>
                                <img src="{{\App\Components\Helpers::systemConfig()['website_url']}}/assets/images/head.png" width="660px" height="56px" style="display:block;">
                            </td>
                        </tr>
                        <tr>
                            <td style="padding-left:40px; padding-right:40px;">
                                <table border="0" cellpadding="0" cellspacing="0" style="border-collapse:collapse;width: 100%;">
                                    <tbody>
                                        <tr>
                                            <td>
                                                <h3 style="margin:0; padding:32px 0; font-size:24px; color:#242D4E; line-height:48px;">尊敬的{{\App\Components\Helpers::systemConfig()['website_name']}}用户</h3>
                                            </td>
                                        </tr>
                                        @yield('content')
                                        <tr>
                                            <td style="padding-top:24px; padding-bottom:40px; border-top:1px solid #E6E9EE;">
                                                <table border="0" cellpadding="0" cellspacing="0" style="border-collapse:collapse;width: 100%;">
                                                    <tbody>
                                                        <tr>
                                                            <td valign="top">
                                                                <div style="margin-bottom:24px; margin-top:12px;">
                                                                    <a style="color: rgb(0, 164, 255);font-size: 15px;display:block;text-decoration:none;" href="{{\App\Components\Helpers::systemConfig()['website_url']}}" target="_blank">{{\App\Components\Helpers::systemConfig()['website_name']}}</a>
                                                                </div>
                                                                <p style="margin: 0px; padding: 0px; line-height: 28px;">
                                                                    <span style="color: rgb(174, 187, 204); font-size: 14px;">此为系统邮件，请勿回复。</span>
                                                                    <br>
                                                                    <span style="color: rgb(174, 187, 204); font-size: 14px;">&copy;&nbsp;2017-{{date("Y")}}&nbsp;<a style="color: rgb(174, 187, 204);text-decoration:none;" href="{{\App\Components\Helpers::systemConfig()['website_url']}}" target="_blank">{{\App\Components\Helpers::systemConfig()['website_name']}}</a>. 版权所有.</span>
                                                                </p>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </body>
</html>