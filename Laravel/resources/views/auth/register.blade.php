@extends('auth.layouts')
@section('title', '注册')
@section('css')
    <style>
        @media screen and (max-height: 575px){  
            .g-recaptcha {
                -webkit-transform:scale(0.81);
                transform:scale(0.81);
                -webkit-transform-origin:0 0; 
                transform-origin:0 0;
            }
        }  
        .geetest_holder.geetest_wind {
            min-width: 245px !important;
        }
    </style>
@endsection
@section('content')
    <!-- BEGIN REGISTRATION FORM -->
    <form class="register-form was-validated" id="register-form" action="{{url('register')}}" method="post" style="display: block;">
        @if(\App\Components\Helpers::systemConfig()['is_register'])
            @if($errors->any())
                <div class="alert alert-danger">
                    <span> {{$errors->first()}} </span>
                </div>
            @endif
            <div class="form-group">
                <input class="form-control" type="text" autocomplete="off" placeholder="请填入邮箱" name="username" id="username" value="{{Request::old('username')}}" required />
                <input type="hidden" name="register_token" value="{{Session::get('register_token')}}" />
                <input type="hidden" name="_token" value="{{csrf_token()}}" />
                <input type="hidden" name="aff" value="{{Session::get('register_aff')}}" />
            </div>
            <div class="form-group">
                <input class="form-control placeholder-no-fix" type="password" autocomplete="off" placeholder="请填入密码" name="password" value="{{Request::old('password')}}" required />
            </div>
            <div class="form-group">
                <input class="form-control placeholder-no-fix" type="password" autocomplete="off" placeholder="请再次填入密码" name="repassword" value="{{Request::old('repassword')}}" required />
            </div>
            @if(\App\Components\Helpers::systemConfig()['is_invite_register'])
                <div class="form-group">
                    <input class="form-control placeholder-no-fix" type="text" autocomplete="off" placeholder="邀请码" name="code" value="{{Request::old('code') ? Request::old('code') : Request::get('code')}}" required />
                </div>
            @endif
            <div class="form-group">
                <div class="custom-control custom-checkbox text-left m-b-10">
                        <input type="checkbox" class="custom-control-input" name="tnc" id="tnc" required="">
                        <label class="custom-control-label" for="tnc">我已阅读并同意遵守</label>
                        <a href="javascript:showTnc();">服务条款</a>
                        <div class="invalid-feedback">请阅读并勾选同意条款</div>
                </div>
            </div>
        @else
            <div class="alert alert-danger">
                <span>系统维护中</span>
            </div>
        @endif
        <div class="form-actions">
            @if(\App\Components\Helpers::systemConfig()['is_register'])
                <button type="submit" class="btn btn-block btn-primary">提 交</button>
            @endif
            <button type="button" class="btn btn-block btn-danger" onclick="login()">返 回</button>
        </div>
    </form>
    <!-- END REGISTRATION FORM -->
@endsection
@section('script')
    <script type="text/javascript">
        // 登录
        function login() {
            window.location.href = '{{url('login')}}';
        }

        // 服务条款
        function showTnc() {
            $.alert({
                title: '服务条款',
                content: '不得通过本站提供的服务发布、转载、传送含有下列内容之一的信息：<br>1.违反宪法确定的基本原则的；<br>2.危害国家安全，泄漏国家机密，颠覆国家政权，破坏国家统一的；<br>3.损害国家荣誉和利益的；<br>4.煽动民族仇恨、民族歧视，破坏民族团结的；<br>5.破坏国家宗教政策，宣扬邪教和封建迷信的； <br>6.散布谣言，扰乱社会秩序，破坏社会稳定的；<br>7.散布淫秽、色情、赌博、暴力、恐怖或者教唆犯罪的；<br>8.侮辱或者诽谤他人，侵害他人合法权益的；<br>9.煽动非法集会、结社、游行、示威、聚众扰乱社会秩序的；<br>10.以非法民间组织名义活动的；<br>11.含有法律、行政法规禁止的其他内容的。',
        		buttons: {
        			confirm: {
        				text: '我已完整阅读并承诺遵守',
        				btnClass: 'btn-danger',
        			},
        		}
            });
        }

        // 发送注册验证码
        function sendVerifyCode() {
            var flag = true; // 请求成功与否标记
            var username = $("#username").val();

            if (username == '' || username == undefined) {
                lightyear.notify("请填入邮箱", 'danger', 3000);
                return false;
            }
            $.ajax({
                type: "POST",
                url: "{{url('sendCode')}}",
                async: false,
                data: {_token: '{{csrf_token()}}', username: username},
                dataType: 'json',
                success: function (ret) {
                    if (ret.status == 'fail') {
                        lightyear.notify(ret.message, 'danger', 3000);
                        $("#sendCode").attr('disabled', false);
                        flag = false;
                    } else {
                        $.alert({title: '提示',content: '验证码已发送至您的邮箱，请稍作等待或查看垃圾箱',buttons: {confirm: {text: '确定',btnClass: 'btn-primary'}}});
                        $("#sendCode").attr('disabled', true);
                        flag = true;
                    }
                },
                error: function (ret) {
                    lightyear.notify("请求异常，请刷新页面重试", 'danger', 3000);
                    flag = false;
                }
            });

            // 请求成功才开始倒计时
            if (flag) {
                // 60秒后重新发送
                var left_time = 60;
                var tt = window.setInterval(function () {
                    left_time = left_time - 1;
                    if (left_time <= 0) {
                        window.clearInterval(tt);
                        $("#sendCode").attr('disabled', false).val('发送');
                    } else {
                        $("#sendCode").val(left_time);
                    }
                }, 1000);
            }
        }

    </script>
@endsection