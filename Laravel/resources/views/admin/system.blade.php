@extends('admin.layouts')
@section('css')
    <link href="/assets/main/plugins/bootstrap-switch/css/bootstrap-switch.min.css" rel="stylesheet" type="text/css" />
@endsection
@section('content')
    <!-- BEGIN CONTENT BODY -->
    <div class="container-fluid p-t-15">
        <!-- BEGIN PAGE BASE CONTENT -->
        <div class="row">
            <div class="col-md-12">
                <!-- BEGIN PROFILE CONTENT -->
                <div class="card">
                    <ul class="nav nav-tabs page-tabs pt-2 pl-3 pr-3">
                        <li class="nav-item">
                            <a class="nav-link {{Request::get('tab') == '' || Request::get('tab') == '1' ? 'active' : ''}}"  href="#tab_1" data-toggle="tab"> 常规设置 </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#tab_2" data-toggle="tab"> 拓展设置 </a>
                        </li>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane {{Request::get('tab') == '' || Request::get('tab') == '1' ? 'active' : ''}}" id="tab_1">
                            <form action="#" method="post" class="edit-form">
                                <div class="form-group">
                                    <label for="website_name">网站名称</label>
                                    <small>（发邮件时展示）</small>
                                    <div class="input-group">
                                        <input class="form-control" type="text" name="website_name" value="{{$website_name}}" id="website_name" />
                                        <button class="btn btn-outline-success m-l-10" type="button" onclick="setSystemVal('website_name', 2);">修改</button>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="website_url">网站地址</label>
                                    <small>（生成重置密码、在线支付必备，示例：https://tv.fmitv.cn）</small>
                                    <div class="input-group">
                                        <input class="form-control" type="text" name="website_url" value="{{$website_url}}" id="website_url" />
                                        <button class="btn btn-outline-success m-l-10" type="button" onclick="setSystemVal('website_url', 2);">修改</button>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="is_register">用户注册</label>
                                    <small>（关闭后无法注册）</small>
                                    <div class="input-group">
                                        <input type="checkbox" class="make-switch" @if($is_register) checked @endif id="is_register" data-on-color="success" data-off-color="danger" data-on-text="启用" data-off-text="关闭">
                                    </div>
                                </div>
                                <form action="#" method="post" class="edit-form">
                                    <div class="form-group">
                                        <label for="register_ip_limit">同IP注册限制</label>
                                        <small>（同IP在24小时内允许注册数量，为0时不限制）</small>
                                        <div class="input-group">
                                            <input class="form-control" type="text" name="register_ip_limit" value="{{$register_ip_limit}}" id="register_ip_limit" />
                                            <span class="input-group-btn">
                                                <button class="btn btn-outline-success m-l-10" type="button" onclick="setSystemVal('register_ip_limit', 2);">修改</button>
                                            </span>
                                        </div>
                                    </div>
                                </form>
                                <div class="form-group">
                                    <label for="is_invite_register">邀请注册</label>
                                    <div class="input-group" id="is_invite_register">
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input type="radio" class="custom-control-input" name="is_invite_register" id="is_invite_register0" value="0" @if($is_invite_register == '0') checked @endif>
                                            <label class="custom-control-label" for="is_invite_register0">关闭</label>
                                        </div>
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input type="radio" class="custom-control-input" name="is_invite_register" id="is_invite_register1" value="1" @if($is_invite_register == '1' || $is_invite_register == '2') checked @endif>
                                            <label class="custom-control-label" for="is_invite_register1">必须</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="is_reset_password">重置密码</label>
                                    <small>（启用后用户可以通过邮件重置密码）</small>
                                    <div class="input-group">
                                        <input type="checkbox" class="make-switch" @if($is_reset_password) checked @endif id="is_reset_password" data-on-color="success" data-off-color="danger" data-on-text="启用" data-off-text="关闭">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="reset_password_times">重置密码次数</label>
                                    <small>（24小时内可以通过邮件重置密码次数）</small>
                                    <div class="input-group">
                                        <input class="form-control" type="text" name="reset_password_times" value="{{$reset_password_times}}" id="reset_password_times" />
                                    <span class="input-group-btn">
                                        <button class="btn btn-outline-success m-l-10" type="button" onclick="setSystemVal('reset_password_times', 2);">修改</button>
                                    </span>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="is_forbid_china">阻止大陆访问</label>
                                    <small>（开启后大陆IP禁止访问）</small>
                                    <div class="input-group">
                                        <input type="checkbox" class="make-switch" @if($is_forbid_china) checked @endif id="is_forbid_china" data-on-color="success" data-off-color="danger" data-on-text="启用" data-off-text="关闭">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="is_forbid_oversea">阻止海外访问</label>
                                    <small>（开启后海外IP(含港澳台)禁止访问）</small>
                                    <div class="input-group">
                                        <input type="checkbox" class="make-switch" @if($is_forbid_oversea) checked @endif id="is_forbid_oversea" data-on-color="success" data-off-color="danger" data-on-text="启用" data-off-text="关闭">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="is_forbid_robot">阻止机器人访问</label>
                                    <small>（如果是机器人、爬虫、代理访问网站则会抛出404错误）</small>
                                    <div class="input-group">
                                        <input type="checkbox" class="make-switch" @if($is_forbid_robot) checked @endif id="is_forbid_robot" data-on-color="success" data-off-color="danger" data-on-text="启用" data-off-text="关闭">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="website_security_code">网站安全码</label>
                                    <small>（非空时必须通过 <a href="/login?securityCode=" target="_blank">安全入口</a> 加上安全码才可访问）</small>
                                    <div class="input-group">
                                        <input class="form-control" type="text" name="website_security_code" value="{{$website_security_code}}" id="website_security_code" />
                                        <div class="btn-group">
                                            <button class="btn btn-outline-success m-l-10" type="button" onclick="setSystemVal('website_security_code', 2);">修改</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="tab-pane" id="tab_2">
                            <form action="#" method="post" class="edit-form">
                                <div class="form-group">
                                    <label for="is_clear_log">自动清除日志</label>
                                    <small>（（推荐）启用后自动清除无用日志）</small>
                                    <div class="input-group">
                                        <input type="checkbox" class="make-switch" @if($is_clear_log) checked @endif id="is_clear_log" data-on-color="success" data-off-color="danger" data-on-text="启用" data-off-text="关闭">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="crash_warning_email">管理员收信地址</label>
                                    <small>（填写此值则用户回复工单都会自动提醒）</small>
                                    <div class="input-group">
                                        <input class="form-control" type="text" name="crash_warning_email" value="{{$crash_warning_email}}" id="crash_warning_email" placeholder="admin@fmitv.loc" />
                                        <span class="input-group-btn">
                                            <button class="btn btn-outline-success m-l-10" type="button" onclick="setSystemVal('crash_warning_email', 2);">修改</button>
                                        </span>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="spider">Spider配置</label>
                                    <div class="input-group">
                                        <input class="form-control" type="text" name="spider" value="{{$spider}}" id="spider" />
                                        <span class="input-group-btn">
                                            <button class="btn btn-outline-success m-l-10" type="button" onclick="setSystemVal('spider', 2);">修改</button>
                                        </span>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="wallpaper_url">APP壁纸配置</label>
                                    <div class="input-group">
                                        <input class="form-control" type="text" name="wallpaper_url" value="{{$wallpaper_url}}" id="wallpaper_url" />
                                        <span class="input-group-btn">
                                            <button class="btn btn-outline-success m-l-10" type="button" onclick="setSystemVal('wallpaper_url', 2);">修改</button>
                                        </span>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <!-- END PROFILE CONTENT -->
            </div>
        </div>
        <!-- END PAGE BASE CONTENT -->
    </div>
    <!-- END CONTENT BODY -->
@endsection
@section('script')
    <script src="/assets/main/plugins/bootstrap-switch/js/bootstrap-switch.min.js" type="text/javascript"></script>

    <script type="text/javascript">
    
        $('.make-switch').bootstrapSwitch();

        // 设置网站
        function setSystemVal(config, func, val='') {
            
            if (func == 1) {
                var value = val;
            }
            if (func == 2) {
                var value = $("#" + config).val();
                if(config == 'default_days' || config == 'expire_days' || config == 'reset_password_times' || config == 'register_ip_limit') {
                    if (value < 0) {
                        $.notify({message: '不能小于0',},{type: 'danger',allow_dismiss: false,placement: {from: "top",align: "center"},delay: 2000,});
                        return;
                    }
                }
            }
            $.post("{{url('admin/setConfig')}}", {
                _token: '{{csrf_token()}}',
                name: config,
                value: value
            }, function (ret) {
                if (ret.status == 'success') {
                    $.notify({
                        message: ret.message,
                    },{
                        type: 'success',
                        allow_dismiss: false,
                        placement: {
                        	from: "top",
                        	align: "center"
                        },
                        delay: 2000,
                    });
                } else {
                    window.location.reload();
                }
            });
        }
        
        // 启用、禁用屏蔽大陆访问
        $('#is_forbid_china').on({
            'switchChange.bootstrapSwitch': function (event, state) {
                var is_forbid_china = state ? 1 : 0;
                setSystemVal('is_forbid_china', 1, is_forbid_china);
            }
        });

        // 启用、禁用屏蔽海外访问
        $('#is_forbid_oversea').on({
            'switchChange.bootstrapSwitch': function (event, state) {
                var is_forbid_oversea = state ? 1 : 0;
                setSystemVal('is_forbid_oversea', 1, is_forbid_oversea);
            }
        });

        // 启用、禁用机器人访问
        $('#is_forbid_robot').on({
            'switchChange.bootstrapSwitch': function (event, state) {
                var is_forbid_robot = state ? 1 : 0;
                setSystemVal('is_forbid_robot', 1, is_forbid_robot);
            }
        });

        // 启用、禁用注册
        $('#is_register').on({
            'switchChange.bootstrapSwitch': function (event, state) {
                var is_register = state ? 1 : 0;
                setSystemVal('is_register', 1, is_register);
            }
        });

        // 必须、禁用邀请注册
        $('#is_invite_register').change(function () {
            var is_invite_register = $("input:radio[name='is_invite_register']:checked").val();
            setSystemVal('is_invite_register', 1, is_invite_register);
        });

        // 启用、禁用用户重置密码
        $('#is_reset_password').on({
            'switchChange.bootstrapSwitch': function (event, state) {
                var is_reset_password = state ? 1 : 0;
                setSystemVal('is_reset_password', 1, is_reset_password);
            }
        });

        // 启用、禁用用户到期自动邮件提醒
        $('#expire_warning').on({
            'switchChange.bootstrapSwitch': function (event, state) {
                var expire_warning = state ? 1 : 0;
                setSystemVal('expire_warning', 1, expire_warning);
            }
        });

        // 自动清除日志
        $('#is_clear_log').on({
            'switchChange.bootstrapSwitch': function (event, state) {
                var is_clear_log = state ? 1 : 0;
                setSystemVal('is_clear_log', 1, is_clear_log);
            }
        });

        // 过期封禁是否禁止账号
        $('#is_ban_status').on({
            'switchChange.bootstrapSwitch': function (event, state) {
                var is_ban_status = state ? 1 : 0;
                setSystemVal('is_ban_status', 1, is_ban_status);
            }
        });

    </script>
@endsection
