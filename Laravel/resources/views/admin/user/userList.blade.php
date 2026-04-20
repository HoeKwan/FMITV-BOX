@extends('admin.layouts')
@section('css')
    <style type="text/css">
        input,select {
            margin-bottom: 5px;
        }
    </style>
@endsection
@section('content')
    <div class="container-fluid p-t-15">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <header class="card-header">
                        <div class="card-title"> 用户列表 </div>
                        <div class="card-actions">
                            <div class="btn-group">
                                <button class="btn btn-sm btn-outline-info m-r-10" onclick="batchAddUsers()"> 批量生成 </button>
                                <button class="btn btn-sm btn-outline-danger" onclick="addUser()"> 添加用户 </button>
                            </div>
                        </div>
                    </header>
                    <div class="card-body">
                        <div class="btn-toolbar form-inline justify-content-between">
                            <div class="form-group">
                                <input type="text" class="form-control" name="username" value="{{Request::get('username')}}" id="username" placeholder="用户名" onkeydown="if(event.keyCode==13){doSearch();}">
                            </div>
                            <div class="form-group">
                                <select class="form-control" name="status" id="status" onChange="doSearch()">
                                    <option value="" @if(Request::get('status') == '') selected @endif>账号状态</option>
                                    <option value="-1" @if(Request::get('status') == '-1') selected @endif>禁用</option>
                                    <option value="0" @if(Request::get('status') == '0') selected @endif>未激活</option>
                                    <option value="1" @if(Request::get('status') == '1') selected @endif>正常</option>
                                </select>
                                <div class="btn-group m-b-5">
                                    <button type="button" class="btn btn-outline-dark m-l-10 m-r-10" onclick="doSearch();">查询</button>
                                    <button type="button" class="btn btn-outline-danger" onclick="doReset();">重置</button>
                                </div>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table id="usertable" class="table table-hover">
                                <thead>
                                <tr>
                                    <th> 操作 </th>
                                    <th> 用户名 </th>
                                    <th> 使用期限 </th>
                                    <th> 备注 </th>
                                    <th> 状态 </th>
                                </tr>
                                </thead>
                                <tbody>
                                    @if ($userList->isEmpty())
                                        <tr>
                                            <td colspan="14" style="text-align: center;">暂无数据</td>
                                        </tr>
                                    @else
                                        @foreach ($userList as $user)
                                            <tr>
                                                <td>
                                                    <div class="btn-group dropdown-btn">
                                                        <button class="btn btn-xs btn-default dropdown-toggle" data-toggle="dropdown" href="javascript:;" aria-expanded="false"></button>
                                                        <ul class="dropdown-menu">
                                                            <li>
                                                                <a class="dropdown-item" href="javascript:editUser('{{$user->id}}');"> 编辑 </a>
                                                            </li>
                                                            <li>
                                                                <a class="dropdown-item" href="javascript:delUser('{{$user->id}}');"> 删除 </a>
                                                            </li>
                                                            <li>
                                                                <a class="dropdown-item" href="javascript:sendMailtoUser('{{$user->id}}');"> 发送邮件 </a>
                                                            </li>
                                                            <li>
                                                                <a class="dropdown-item" href="javascript:switchToUser('{{$user->id}}');"> 切换身份 </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </td>
                                                <td> {{$user->username}} </td>
                                                <td class="center">
                                                    @if ($user->expireWarning == '-1')
                                                        <span class="badge badge-danger-light"> {{$user->expire_time}} </span>
                                                    @elseif ($user->expireWarning == '0')
                                                        <span class="badge badge-warning-light"> {{$user->enable_time}} 至 {{$user->expire_time}} </span>
                                                    @elseif ($user->expireWarning == '1')
                                                        <span class="badge badge-brown-light"> {{$user->enable_time}} 至 {{$user->expire_time}} </span>
                                                    @else
                                                        <span class="badge"> {{$user->enable_time}} 至 {{$user->expire_time}} </span>
                                                    @endif
                                                </td>
                                                <td> {{$user->remark}} </td>
                                                <td>
                                                    @if ($user->status > 0)
                                                        <span class="badge badge-success-light">正常</span>
                                                    @elseif ($user->status < 0)
                                                        <span class="badge badge-danger-light">禁用</span>
                                                    @else
                                                        <span class="badge">未激活</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>
                        </div>
                        <div class="m-l-5" role="status" aria-live="polite">共 {{$userList->total()}} 个账号</div>
                        <div class="pagination no-gutters float-right">{{ $userList->links() }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script src="/assets/main/plugins/clipboardjs/clipboard.min.js" type="text/javascript"></script>
    <script type="text/javascript">

        // 批量生成账号
        function batchAddUsers() {
            $.alert({
                title: '注意',
                content: '将自动生成1个账号，确定继续吗？',
                type: 'orange',
                buttons: {
                    confirm: {
                        text: '确定',
                        btnClass: 'btn-warning',
                        action: function() {
                            $.post("{{url('admin/batchAddUsers')}}", {_token:'{{csrf_token()}}'}, function(ret) {
                                if (ret.status == 'success') {
                                    $.alert({title: '提示',content: ret.message,type: 'green',buttons: {confirm: {text: '确定',btnClass: 'btn-primary',action: function() {window.location.reload();}}}});
                                }
                            });
                        }
                    },
                    cancel: {
                        text: '取消',
                        btnClass: 'btn-default'
                    }
                }
            });
        }

        // 添加账号
        function addUser() {
            window.location.href = '{{url('admin/addUser')}}';
        }

        // 编辑账号
        function editUser(id) {
            window.location.href = '{{url('admin/editUser?id=')}}' + id;
        }

        // 删除账号
        function delUser(id) {
            $.alert({
                title: '警告',
                content: '确定删除账号？',
                type: 'red',
                animation: 'zoom',
                closeAnimation: 'scale',
                buttons: {
                    confirm: {
                        text: '确定',
                        btnClass: 'btn-danger',
                        action: function() {
                            $.post("{{url('admin/delUser')}}", {id:id, _token:'{{csrf_token()}}'}, function(ret) {
                                if (ret.status == 'success') {
                                    $.alert({title: '提示',content: ret.message,type: 'green',buttons: {confirm: {text: '确定',btnClass: 'btn-primary',action: function() {window.location.reload();}}}});
                                }
                            });
                        }
                    },
                    cancel: {
                        text: '取消',
                        btnClass: 'btn-default'
                    }
                }
            });
        }

        // 搜索
        function doSearch() {
            var username = $("#username").val();
            var status = $("#status option:checked").val();
            var enable = $("#enable option:checked").val();

            window.location.href = '{{url('admin/userList')}}' + '?username=' + username + '&status=' + status + '&enable=' + enable;
        }

        // 重置
        function doReset() {
            window.location.href = '{{url('admin/userList')}}';
        }

        // 发送邮件
        function sendMailtoUser(id) {
            window.location.href = '{{url('admin/sendMailtoUser?id=')}}' + id;
        }

        // 切换用户身份
        function switchToUser(user_id) {
            $.ajax({
                'url': "{{url("/admin/switchToUser")}}",
                'data': {
                    'user_id': user_id,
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
                                        window.location.href = "/user";
                                    }
                                }
                            }
                        });
                    }
                }
            });
        }
        
        // 修正table的dropdown
        $('.table-responsive').on('show.bs.dropdown', function () {
            $('.dropdown-btn').css( "position", "inherit" );
        });
        
        $('.table-responsive').on('hide.bs.dropdown', function () {
            $('.dropdown-btn').css( "position", "relative" );
        });
        
    </script>
@endsection