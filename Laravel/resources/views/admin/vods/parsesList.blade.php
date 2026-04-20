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
                        <div class="card-title">解析接口列表</div>
                        <div class="card-actions">
                            <div class="btn-group">
                                <button class="btn btn-sm btn-outline-info" onclick="addParse()"> 添加接口 </button>
                                <button class="btn btn-sm btn-outline-info" data-toggle="modal" data-target="#import"> 导入 </button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                <tr>
                                    <th> # </th>
                                    <th> 接口 </th>
                                    <th> 类型 </th>
                                    <th> 排序 </th>
                                    <th> 用户代理 </th>
                                    <th> 操作 </th>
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
                                            <td> {{$vo->name}} </td>
                                            @if ($vo->type == '0')
                                                <td><span class="badge badge-info-light"> 普通接口 </span></td>
                                            @elseif ($vo->type == '1')
                                                <td><span class="badge badge-info-light"> Json接口 </span></td>
                                            @elseif ($vo->type == '2')
                                                <td><span class="badge badge-info-light"> Json聚合 </span></td>
                                            @elseif ($vo->type == '3')
                                                <td><span class="badge badge-info-light"> 聚合接口 </span></td>
                                            @else
                                                <td><span class="badge badge-info-light"> 未知 </span></td>
                                            @endif
                                            <td> {{$vo->sort}} </td>
                                            <td> {{Str::limit($vo->useragent, 20)}} </td>
                                            <td>
                                                <button type="button" class="btn btn-sm btn-outline-info" onclick="editParse('{{$vo->id}}')"> 编辑 </button>
                                                <button type="button" class="btn btn-sm btn-outline-danger" onclick="delParse('{{$vo->id}}')"> 删除 </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endif
                                </tbody>
                            </table>
                        </div>
                        <div class="m-l-5" role="status" aria-live="polite">共 {{$list->total()}} 个接口</div>
                        <div class="pagination no-gutters float-right">{{ $list->links() }}</div>
                    </div>
                </div>
                <!-- END EXAMPLE TABLE PORTLET-->
            </div>
        </div>
        <!-- END PAGE BASE CONTENT -->
        <div id="import" class="modal fade" tabindex="-1" data-keyboard="false">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h6 class="modal-title">导入接口</h6>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                          <span aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="alert alert-danger" style="display: none; text-align: center;" id="msg"></div>
                        <textarea class="form-control"  name="content" id="content" rows="7"placeholder="请填入Json内容"></textarea>
                    </div>
                    <div class="modal-footer">
                        <button type="button" data-dismiss="modal" class="btn dark btn-outline-dark">关闭</button>
                        <button type="button" class="btn btn-outline-danger" onclick="importParse()">提交</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- END CONTENT BODY -->
@endsection
@section('script')
    <script type="text/javascript">
        // 添加解析接口
        function addParse() {
            window.location.href = '{{url('admin/addParse')}}';
        }

        // 编辑解析接口
        function editParse(id) {
            window.location.href = '{{url('admin/editParse?id=')}}' + id + '&page=' + '{{Request::get('page', 1)}}';
        }

        // 导入解析接口
        function importParse()
        {
            var content = $("#content").val();

            if (content == '') {
                $("#msg").show().html("内容不能为空。");
                $("#content").focus();
                return false;
            }

            $.post("{{url('admin/importParse')}}", {_token:'{{csrf_token()}}', jsonData:content}, function(ret) {
                if (ret.status == 'success') {
                    $.alert({title: '提示',content: ret.message,type: 'green',buttons: {confirm: {text: '确定',btnClass: 'btn-primary',action: function() {window.location.reload();}}}});
                }
            });
        }
        
        // 删除解析接口
        function delParse(id) {
            $.alert({
                title: '警告',
                content: '确定删除接口？',
                type: 'red',
                buttons: {
                    confirm: {
                        text: '确定',
                        btnClass: 'btn-danger',
                        action: function() {
                            $.post("{{url('admin/delParse')}}", {id:id, _token:'{{csrf_token()}}'}, function(ret) {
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
    </script>
@endsection