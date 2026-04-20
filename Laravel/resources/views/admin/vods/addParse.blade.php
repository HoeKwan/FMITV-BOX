@extends('admin.layouts')
@section('css')
@endsection
@section('content')
    <div class="container-fluid p-t-15">
        <div class="row">
            <div class="col-md-12">
                @if (Session::has('successMsg'))
                    <div class="alert alert-success">
                        <button class="close" data-close="alert"></button>
                        {{Session::get('successMsg')}}
                    </div>
                @endif
                @if (Session::has('errorMsg'))
                    <div class="alert alert-danger">
                        <button class="close" data-close="alert"></button>
                        <strong>错误：</strong> {{Session::get('errorMsg')}}
                    </div>
                @endif

                <div class="card">
                    <div class="card-header">
                        <div class="card-title">添加解析接口</div>
                        <div class="card-actions">
                            <div class="btn-group">
                                <button class="btn btn-sm btn-outline-info" type="button" onclick="do_submit()"> 提交 </button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label>名称</label>
                            <input type="text" class="form-control" name="name" id="name" autofocus required>
                        </div>
                        <div class="form-group">
                            <label for="type">类型</label>
                            <div class="input-group" id="type">
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" class="custom-control-input" name="type" id="type0" value="0" checked>
                                    <label class="custom-control-label" for="type0">普通接口</label>
                                </div>
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" class="custom-control-input" name="type" id="type1" value="1">
                                    <label class="custom-control-label" for="type1">Json接口</label>
                                </div>
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" class="custom-control-input" name="type" id="type2" value="2">
                                    <label class="custom-control-label" for="type2">Json聚合</label>
                                </div>
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" class="custom-control-input" name="type" id="type3" value="3">
                                    <label class="custom-control-label" for="type3">聚合接口</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>排序</label>
                            <input type="text" class="form-control" name="sort"  value="0" id="sort">
                        </div>
                        <div class="form-group">
                            <label>解析地址</label>
                            <input type="text" class="form-control" name="url" id="url">
                        </div>
                        <div class="form-group">
                            <label>用户代理</label>
                            <input type="text" class="form-control" name="useragent" id="useragent">
                        </div>
                        <div class="form-group">
                            <label>解析标识</label>
                            <textarea class="form-control"  name="flags" id="flags" rows="7" placeholder="解析标识"></textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script type="text/javascript">
    
        // ajax同步提交
        function do_submit() {
            var _token = '{{csrf_token()}}';
            var name = $('#name').val();
            var sort = $('#sort').val();
            var url = $('#url').val();
            var type = $("input:radio[name='type']:checked").val();
            var useragent = $('#useragent').val();
            var flags = $('#flags').val();

            $.ajax({
                type: "POST",
                url: "{{url('admin/addParse')}}",
                async: false,
                data: {_token:_token, type:type, name:name, sort:sort, url:url, useragent:useragent, flags:flags},
                dataType: 'json',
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
                                        window.location.href = '{{url('admin/parsesList')}}';
                                    }
                                }
                            }
                        });
                    }
                }
            });

            return false;
        }
    </script>
@endsection