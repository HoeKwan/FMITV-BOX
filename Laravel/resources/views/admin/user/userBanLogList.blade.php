@extends('admin.layouts')
@section('css')
    <style type="text/css">
        input,select {
            margin-bottom: 5px;
        }
    </style>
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
                        <div class="card-title">用户封禁记录</div>
                    </div>
                    <div class="card-body">
                        <div class="btn-toolbar form-inline justify-content-between">
                            <div class="form-group">
                                <input type="text" class="form-control" name="username" value="{{Request::get('username')}}" id="username" placeholder="用户名" onkeydown="if(event.keyCode==13){do_search();}">
                            </div>
                            <div class="form-group m-b-5">
                                <button type="button" class="btn btn-outline-dark m-r-10" onclick="doSearch();">查询</button>
                                <button type="button" class="btn btn-outline-danger" onclick="doReset();">重置</button>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                <tr>
                                    <th> # </th>
                                    <th> 用户名 </th>
                                    <th> 描述 </th>
                                    <th> 发生时间 </th>
                                </tr>
                                </thead>
                                <tbody>
                                    @if($list->isEmpty())
                                        <tr>
                                            <td colspan="5" style="text-align: center;">暂无数据</td>
                                        </tr>
                                    @else
                                        @foreach($list as $vo)
                                            <tr>
                                                <td> {{$vo->id}} </td>
                                                <td> {{empty($vo->user) ? '【账号已删除】' : $vo->user->username}} </td>
                                                <td> {{$vo->desc}} </td>
                                                <td> {{$vo->created_at}} </td>
                                            </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>
                        </div>
                        <div class="m-l-5" role="status" aria-live="polite">共 {{$list->total()}} 条记录</div>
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
        // 搜索
        function doSearch() {
            var username = $("#username").val();

            window.location.href = '{{url('admin/userBanLogList')}}' + '?username=' + username;
        }

        // 重置
        function doReset() {
            window.location.href = '{{url('admin/userBanLogList')}}';
        }
    </script>
@endsection