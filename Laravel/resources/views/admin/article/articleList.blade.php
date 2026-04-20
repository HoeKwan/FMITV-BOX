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
                        <div class="card-title">文章列表</div>
                        <div class="card-actions">
                            <div class="btn-group">
                                <button class="btn btn-sm btn-outline-info" onclick="addArticle()"> 添加文章 </button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                <tr>
                                    <th> # </th>
                                    <th> 类型 </th>
                                    <th> 标题 </th>
                                    <th> 发布日期 </th>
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
                                            @if ($vo->type == '1')
                                                <td> 公告 </td>
                                            @elseif ($vo->type == '2')
                                                <td> 更新日志 </td>
                                            @else
                                                <td> 未知 </td>
                                            @endif
                                            <td> <a href="{{url('admin/article?id=' . $vo->id)}}" target="_blank"> {{Str::limit($vo->title, 80)}} </a> </td>
                                            <td> {{$vo->created_at}} </td>
                                            <td>
                                                <button type="button" class="btn btn-sm btn-outline-info" onclick="editArticle('{{$vo->id}}')"> 编辑 </button>
                                                <button type="button" class="btn btn-sm btn-outline-danger" onclick="delArticle('{{$vo->id}}')"> 删除 </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endif
                                </tbody>
                            </table>
                        </div>
                        <div class="m-l-5" role="status" aria-live="polite">共 {{$list->total()}} 篇文章</div>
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
        // 添加文章
        function addArticle() {
            window.location.href = '{{url('admin/addArticle')}}';
        }

        // 编辑文章
        function editArticle(id) {
            window.location.href = '{{url('admin/editArticle?id=')}}' + id + '&page=' + '{{Request::get('page', 1)}}';
        }

        // 删除文章
        function delArticle(id) {
            $.alert({
                title: '警告',
                content: '确定删除文章？',
                type: 'red',
                buttons: {
                    confirm: {
                        text: '确定',
                        btnClass: 'btn-danger',
                        action: function() {
                            $.post("{{url('admin/delArticle')}}", {id:id, _token:'{{csrf_token()}}'}, function(ret) {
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