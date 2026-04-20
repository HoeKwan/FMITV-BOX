@extends('user.layouts')
@section('css')
@endsection
@section('content')
    <!-- BEGIN CONTENT BODY -->
    <div class="container-fluid p-t-15">
        <!-- BEGIN PAGE BASE CONTENT -->
        <div class="row">
            <div class="col-md-12">
                <!-- BEGIN EXAMPLE TABLE PORTLET-->
                <div class="card fadeInUp animated" style="animation-duration: 1500ms; animation-delay: 500ms;">
                    <div class="card-header">
                        <div class="card-title">登录设备</div>
                        <div class="card-actions">
                            <div class="btn-group">
                                <button class="btn btn-sm btn-outline-info" onclick="refreshDevices()"> 刷新 </button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                <tr>
                                    <th> # </th>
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
        function refreshDevices() {
            $.ajax({
                url: "{{ url('devicesList') }}",
                method: 'GET',
                dataType: 'json',
                headers: {
                    'Accept': 'application/json'
                },
                success: function(data) {
                    var html = ''; // 用于存放构建的表格 HTML
        
                    // 遍历设备数据，构建表格行
                    $.each(data.devices, function(index, device) {
                        // 格式化日期时间
                        var options = { year: 'numeric', month: '2-digit', day: '2-digit', hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false };
                        var formatter = new Intl.DateTimeFormat('en-US', options);
                        var createdAt = formatter.format(new Date(device.created_at)).replace(/(\d+)\/(\d+)\/(\d+), (\d+):(\d+):(\d+)/, '$3-$1-$2 $4:$5:$6');
                        var updatedAt = formatter.format(new Date(device.updated_at)).replace(/(\d+)\/(\d+)\/(\d+), (\d+):(\d+):(\d+)/, '$3-$1-$2 $4:$5:$6');
                        
                        html += '<tr>' +
                            '<td>' + (index + 1) + '</td>' +
                            '<td>' + device.model + '</td>' +
                            '<td>' + device.android_id + '</td>' +
                            '<td>' + device.appuser_uuid + '</td>' +
                            '<td>' + createdAt + '</td>' +
                            '<td>' + updatedAt + '</td>' +
                            '<td>' +
                                '<button type="button" class="btn btn-sm btn-outline-danger" onclick="delDevice(' + device.id + ')"> 删除 </button>' +
                            '</td>' +
                        '</tr>';
                    });
        
                    // 将构建好的表格 HTML 插入到表格中
                    $('.table-responsive table tbody').html(html);
                },
                error: function(error) {
                    console.error(error);
                }
            });
        }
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
                            $.post("{{url('delDevice')}}", {id:id, _token:'{{csrf_token()}}'}, function(ret) {
                                if (ret.status == 'success') {
                                    $.notify({message: ret.message,},{type: 'success',allow_dismiss: false,placement: {from: "top",align: "center"},delay: 2000,offset: 70,z_index: 1});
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
        // 初始化页面时调用刷新设备列表
        $(document).ready(function() {
            //refreshDevices();
            setInterval(function() {refreshDevices();}, 1000);
        });
    </script>
@endsection