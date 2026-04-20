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
                        <div class="card-title">点播站点列表</div>
                        <div class="card-actions">
                            <div class="btn-group">
                                <button class="btn btn-sm btn-outline-info" onclick="addSite()"> 添加站点 </button>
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
                                    <th> Key </th>
                                    <th> 站点 </th>
                                    <th> 类型 </th>
                                    <th> 排序 </th>
                                    <th> 功能 </th>
                                    <th> 操作 </th>
                                </tr>
                                </thead>
                                <tbody>
                                @if($list->isEmpty())
                                    <tr>
                                        <td colspan="6" style="text-align: center;">暂无数据</td>
                                    </tr>
                                @else
                                    @foreach($list as $vo)
                                        <tr>
                                            <td> {{$vo->id}} </td>
                                            <td> {{$vo->site}} </td>
                                            <td> {{$vo->name}} </td>
                                            @if ($vo->type == '0')
                                                <td><span class="badge badge-info-light"> XML数据 </span></td>
                                            @elseif ($vo->type == '1')
                                                <td><span class="badge badge-info-light"> Json数据 </span></td>
                                            @elseif ($vo->type == '2')
                                                <td><span class="badge badge-info-light"> 本地爬虫 </span></td>
                                            @elseif ($vo->type == '3')
                                                <td><span class="badge badge-info-light"> 自定义爬虫 </span> </td>
                                            @elseif ($vo->type == '4')
                                                <td><span class="badge badge-info-light"> 服务器爬虫 </span></td>
                                            @else
                                                <td><span class="badge badge-info-light"> 未知 </span></td>
                                            @endif
                                            <td> {{$vo->sort}} </td>
                                            <td>
                                                @if ($vo->searchable == '1')
                                                    <span class="badge badge-info-light"> 可搜索 </span>
                                                @endif
                                                @if ($vo->quickSearch == '1')
                                                    <span class="badge badge-info-light"> 可快速搜索 </span>
                                                @endif
                                                @if ($vo->filterable == '1')
                                                    <span class="badge badge-info-light"> 可筛选 </span>
                                                @endif
                                                @if ($vo->changeable == '1')
                                                    <span class="badge badge-info-light"> 可变更 </span>
                                                @endif
                                            </td>
                                            <td>
                                                <button type="button" class="btn btn-sm btn-outline-info" onclick="editSite('{{$vo->id}}')"> 编辑 </button>
                                                <button type="button" class="btn btn-sm btn-outline-danger" onclick="delSite('{{$vo->id}}')"> 删除 </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endif
                                </tbody>
                            </table>
                        </div>
                        <div class="m-l-5" role="status" aria-live="polite">共 {{$list->total()}} 个站点</div>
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
                        <h6 class="modal-title">导入站点</h6>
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
                        <button type="button" class="btn btn-outline-danger" onclick="importSite()">提交</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- END CONTENT BODY -->
@endsection
@section('script')
    <script type="text/javascript">
        // 添加站点
        function addSite() {
            window.location.href = '{{url('admin/addSite')}}';
        }

        // 编辑站点
        function editSite(id) {
            window.location.href = '{{url('admin/editSite?id=')}}' + id + '&page=' + '{{Request::get('page', 1)}}';
        }

        // 导入站点
        function importSite()
        {
            var content = $("#content").val();

            if (content == '') {
                $("#msg").show().html("内容不能为空。");
                $("#content").focus();
                return false;
            }

            $.post("{{url('admin/importSite')}}", {_token:'{{csrf_token()}}', jsonData:content}, function(ret) {
                if (ret.status == 'success') {
                    $.alert({title: '提示',content: ret.message,type: 'green',buttons: {confirm: {text: '确定',btnClass: 'btn-primary',action: function() {window.location.reload();}}}});
                }
            });
        }
        
        // 删除站点
        function delSite(id) {
            $.alert({
                title: '警告',
                content: '确定删除站点？',
                type: 'red',
                buttons: {
                    confirm: {
                        text: '确定',
                        btnClass: 'btn-danger',
                        action: function() {
                            $.post("{{url('admin/delSite')}}", {id:id, _token:'{{csrf_token()}}'}, function(ret) {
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