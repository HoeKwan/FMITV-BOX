@extends('admin.layouts')
@section('css')
    <link rel="stylesheet" type="text/css" href="/assets/main/js/bootstrap-datepicker/bootstrap-datepicker3.min.css" />
@endsection
@section('content')
    <!-- BEGIN CONTENT BODY -->
    <div class="container-fluid p-t-15">
        <!-- BEGIN FORM-->
        <form action="{{url('admin/editUser')}}" method="post" class="form-horizontal" onsubmit="return do_submit();">
            <div class="row">
                <div class="col-md-6">
                    <div class="card">
                        <header class="card-header">
                            <div class="card-title">账号信息</div>
                            <div class="card-actions">
                                <button class="btn btn-sm btn-outline-info m-r-5" onclick="replyTicket()">提交</button>
                                <button type="button" class="btn btn-sm btn-outline-danger m-r-5" onclick="switchToUser()">切换身份</button>
                            </div>
                        </header>
                        <div class="card-body">
                            <div class="form-group">
                                <label for="username">用户名</label>
                                <input type="text" class="form-control" name="username" value="{{$user->username}}" id="username" autocomplete="off" autofocus required />
                            </div>
                            <div class="form-group">
                                <label for="password">密码</label>
                                <input type="text" class="form-control" name="password" value="" id="password" placeholder="不填则不变" autocomplete="off" />
                            </div>
                            <div class="form-group">
                                <label>有效期</label>
                                <div class="input-group" data-provide="datepicker">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">从</span>
                                    </div>
                                    <input type="text" class="form-control" name="enable_time" value="{{$user->enable_time}}" id="enable_time" autocomplete="off" />
                                    <div class="input-group-prepend input-group-append">
                                        <span class="input-group-text">至</span>
                                    </div>
                                    <input type="text" class="form-control" name="expire_time" value="{{$user->expire_time}}" id="expire_time" autocomplete="off" />
                                </div>
                                <small class="help-block"> 留空默认为一年 </small>
                            </div>
                            <div class="form-group">
                                <label class="d-block" for="status">账户状态</label>
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" class="custom-control-input" name="status" id="status1" value="1" {{$user->status == '1' ? 'checked' : ''}}>
                                    <label class="custom-control-label" for="status1">正常</label>
                                </div>
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" class="custom-control-input" name="status" id="status0" value="0" {{$user->status == '0' ? 'checked' : ''}}>
                                    <label class="custom-control-label" for="status0">未激活</label>
                                </div>
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" class="custom-control-input" name="status" id="status2" value="-1" {{$user->status == '-1' ? 'checked' : ''}}>
                                    <label class="custom-control-label" for="status2">禁用</label>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="d-block" for="is_admin">管理员</label>
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" class="custom-control-input" name="is_admin" id="is_admin1" value="1" {{$user->is_admin == '1' ? 'checked' : ''}}>
                                    <label class="custom-control-label" for="is_admin1">是</label>
                                </div>
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" class="custom-control-input" name="is_admin" id="is_admin0" value="0" {{$user->is_admin == '0' ? 'checked' : ''}}>
                                    <label class="custom-control-label" for="is_admin0">否</label>
                                </div>
                            </div>
                            <hr>
                            <div class="form-group">
                                <label for="remark">备注</label>
                                <textarea class="form-control" rows="3" name="remark" id="remark">{{$user->remark}}</textarea>
                            </div>
                            <hr>
                            <div class="form-group">
                                <label for="referral_uid">邀请人：</label>
                                <span> {{empty($user->referral) ? '无邀请人' : $user->referral->username}} </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
        <!-- END FORM-->
        <!-- END PAGE BASE CONTENT -->
    </div>
    <!-- END CONTENT BODY -->
@endsection
@section('script')
    <!--日期选择插件-->
    <script type="text/javascript" src="/assets/main/js/bootstrap-datepicker/bootstrap-datepicker.min.js"></script>
    <script type="text/javascript" src="/assets/main/js/bootstrap-datepicker/locales/bootstrap-datepicker.zh-CN.min.js"></script>
    <script type="text/javascript">
        // 切换用户身份
        function switchToUser() {
            $.ajax({
                'url': "{{url("/admin/switchToUser")}}",
                'data': {
                    'user_id': '{{$user->id}}',
                    '_token': '{{csrf_token()}}'
                },
                'dataType': "json",
                'type': "POST",
                success: function (ret) {
                    if (ret.status == 'success') {
                        $.alert({
                            title: '提示',
                            content: ret.message,
                            type: 'green',
                            buttons: {
                                confirm: {
                                    text: '确定',
                                    btnClass: 'btn-primary',
                                    action: function() {
                                        window.location.href = '{{url('/user')}}';
                                    }
                                }
                            }
                        });
                    }
                }
            });
        }

        // ajax同步提交
        function do_submit() {
            var _token = '{{csrf_token()}}';
            var id = '{{Request::get('id')}}';
            var username = $('#username').val();
            var password = $('#password').val();
            var status = $("input:radio[name='status']:checked").val();
            var enable_time = $('#enable_time').val();
            var expire_time = $('#expire_time').val();
            var is_admin = $("input:radio[name='is_admin']:checked").val();
            var remark = $('#remark').val();

            $.ajax({
                type: "POST",
                url: "{{url('admin/editUser')}}",
                async: false,
                data: {
                    _token:_token,
                    id:id,
                    username: username,
                    password:password,
                    status:status,
                    enable_time:enable_time,
                    expire_time:expire_time,
                    is_admin:is_admin,
                    remark:remark,
                },
                dataType: 'json',
                success: function (ret) {
                    if (ret.status == 'success') {
                        $.alert({
                            title: '提示',
                            content: '更新成功，是否返回？',
                            type: 'green',
                            buttons: {
                                confirm: {
                                    text: '确定',
                                    btnClass: 'btn-primary',
                                    action: function() {
                                        window.location.href = '{{url('admin/userList?page=') . Request::get('page')}}';
                                    }
                                }
                            }
                        });
                    } else {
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
                            offset: 70,
                            z_index: 1
                        });
                    }
                }
            });

            return false;
        }
    </script>
@endsection