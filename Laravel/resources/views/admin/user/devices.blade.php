@extends('admin.layouts')
@section('css')
@endsection
@section('content')
    <!-- BEGIN CONTENT BODY -->
    <div class="container-fluid p-t-15">
        <!-- BEGIN PAGE BASE CONTENT -->
        <div class="row">
            <div class="col-md-12">
                <!-- BEGIN EXAMPLE TABLE PORTLET-->
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">登录设备</div>
                    </div>
                    <div class="card-body">
                        <div class="btn-toolbar form-inline justify-content-between">
                            <div class="form-group">
                                <input type="text" class="form-control" name="username" value="{{Request::get('username')}}" id="username" placeholder="用户名" onkeydown="if(event.keyCode==13){doSearch();}">
                            </div>
                            <div class="form-group">
                                <div class="btn-group m-b-5">
                                    <button type="button" class="btn btn-outline-dark m-l-10 m-r-10" onclick="doSearch();">查询</button>
                                    <button type="button" class="btn btn-outline-danger" onclick="doReset();">重置</button>
                                </div>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                <tr>
                                    <th> # </th>
                                    <th> 用户名 </th>
                                    <th> 型号 </th>
                                    <th> 设备ID </th>
                                    <th> 应用ID </th>
                                    <th> 注册时间 </th>
                                    <th> 最后登录 </th>
                                    <th> 操作 </th>
                                </tr>
                                </thead>
                                <tbody>
                                @if($list->isEmpty())
                                    <tr>
                                        <td colspan="7" style="text-align: center;">暂无数据</td>
                                    </tr>
                                @else
                                    @foreach($list as $vo)
                                        <tr>
                                            <td> {{$loop->index + 1}} </td>
                                            <td> {{$vo->user->username}} </td>
                                            <td> {{$vo->model}} </td>
                                            <td> {{$vo->android_id}} </td>
                                            <td> {{$vo->appuser_uuid}} </td>
                                            <td> {{$vo->created_at}} </td>
                                            <td> {{$vo->updated_at}} </td>
                                            <td>
                                                <button type="button" class="btn btn-sm btn-outline-danger" onclick="delDevice('{{$vo->id}}')"> 删除 </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endif
                                </tbody>
                            </table>
                        </div>
                        <div class="m-l-5" role="status" aria-live="polite">共 {{$list->total()}} 个设备</div>
                        <div class="pagination no-gutters float-right">{{ $list->links() }}</div>
                    </div>
                </div>
                <!-- END EXAMPLE TABLE PORTLET-->
            </div>
        </div>
        <!-- END PAGE BASE CONTENT -->
    </div>
    <!-- END CONTENT BODY -->
@endsection
@section('script')
    <script type="text/javascript">
        // 删除设备
        function delDevice(id) {
            $.alert({
                title: '警告',
                content: '确定删除设备？',
                type: 'red',
                buttons: {
                    confirm: {
                        text: '确定',
                        btnClass: 'btn-danger',
                        action: function() {
                            $.post("{{url('admin/delDevice')}}", {id:id, _token:'{{csrf_token()}}'}, function(ret) {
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

            window.location.href = '{{url('admin/devicesList')}}' + '?&username=' + username;
        }

        // 重置
        function doReset() {
            window.location.href = '{{url('admin/devicesList')}}';
        }
    </script>
@endsection