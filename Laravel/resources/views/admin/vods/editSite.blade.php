@extends('admin.layouts')
@section('css')
@endsection
@section('content')
    <!-- BEGIN CONTENT BODY -->
    <div class="container-fluid p-t-15">
        <!-- BEGIN PAGE BASE CONTENT -->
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
                <!-- BEGIN PORTLET-->
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">修改点播站点</div>
                        <div class="card-actions">
                            <div class="btn-group">
                                <button class="btn btn-sm btn-outline-info" type="button" onclick="do_submit()"> 提交 </button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <!-- BEGIN FORM-->
                        <form action="{{url('admin/editSite')}}" method="post" enctype="multipart/form-data" class="form-horizontal">
                                <div class="form-group">
                                    <label>Key</label>
                                    <input type="text" class="form-control" name="site" id="site" value="{{$site->site}}" autofocus required>
                                    <input type="hidden" name="_token" value="{{csrf_token()}}">
                                </div>
                                <div class="form-group">
                                    <label>站点</label>
                                    <input type="text" class="form-control" name="name" id="name" value="{{$site->name}}">
                                </div>
                                <div class="form-group">
                                    <label for="type">类型</label>
                                    <div class="input-group" id="type">
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input type="radio" class="custom-control-input" name="type" id="type0" value="0" {{$site->type == '0' ? 'checked' : ''}}>
                                            <label class="custom-control-label" for="type1">XML数据</label>
                                        </div>
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input type="radio" class="custom-control-input" name="type" id="type1" value="1" {{$site->type == '1' ? 'checked' : ''}}>
                                            <label class="custom-control-label" for="type1">Json数据</label>
                                        </div>
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input type="radio" class="custom-control-input" name="type" id="type2" value="2" {{$site->type == '2' ? 'checked' : ''}}>
                                            <label class="custom-control-label" for="type2">本地爬虫</label>
                                        </div>
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input type="radio" class="custom-control-input" name="type" id="type3" value="3" {{$site->type == '3' ? 'checked' : ''}}>
                                            <label class="custom-control-label" for="type3">Jar爬虫(默认)</label>
                                        </div>
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input type="radio" class="custom-control-input" name="type" id="type4" value="4" {{$site->type == '4' ? 'checked' : ''}}>
                                            <label class="custom-control-label" for="type4">服务器爬虫</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>排序</label>
                                    <input type="text" class="form-control" name="api" id="sort" value="{{$site->sort}}">
                                </div>
                                <div class="form-group">
                                    <label>API</label>
                                    <input type="text" class="form-control" name="api" id="api" value="{{$site->api}}">
                                </div>
                                <div class="form-group">
                                    <label>JAR包</label>
                                    <input type="text" class="form-control" name="jar" id="jar" value="{{$site->jar}}">
                                </div>
                                <div class="form-group">
                                    <label>解析地址</label>
                                    <input type="text" class="form-control" name="playUrl" id="playUrl" value="{{$site->playUrl}}">
                                </div>
                                <div class="form-group">
                                    <label for="type">可搜索的</label>
                                    <div class="input-group" id="searchable">
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input type="radio" class="custom-control-input" name="searchable" id="searchable1" value="1" {{$site->searchable == '1' ? 'checked' : ''}}>
                                            <label class="custom-control-label" for="searchable1">是</label>
                                        </div>
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input type="radio" class="custom-control-input" name="searchable" id="searchable0" value="0" {{$site->searchable == '0' ? 'checked' : ''}}>
                                            <label class="custom-control-label" for="searchable0">否</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="type">可快速搜索</label>
                                    <div class="input-group" id="searchable">
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input type="radio" class="custom-control-input" name="quickSearch" id="quickSearch1" value="1" {{$site->quickSearch == '1' ? 'checked' : ''}}>
                                            <label class="custom-control-label" for="quickSearch1">是</label>
                                        </div>
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input type="radio" class="custom-control-input" name="quickSearch" id="quickSearch0" value="0" {{$site->quickSearch == '0' ? 'checked' : ''}}>
                                            <label class="custom-control-label" for="quickSearch0">否</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="type">可筛选的</label>
                                    <div class="input-group" id="searchable">
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input type="radio" class="custom-control-input" name="filterable" id="filterable1" value="1" {{$site->filterable == '1' ? 'checked' : ''}}>
                                            <label class="custom-control-label" for="filterable1">是</label>
                                        </div>
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input type="radio" class="custom-control-input" name="filterable" id="filterable0" value="0" {{$site->filterable == '0' ? 'checked' : ''}}>
                                            <label class="custom-control-label" for="filterable0">否</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="type">可变更的</label>
                                    <div class="input-group" id="searchable">
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input type="radio" class="custom-control-input" name="changeable" id="changeable1" value="1" {{$site->changeable == '1' ? 'checked' : ''}}>
                                            <label class="custom-control-label" for="changeable1">是</label>
                                        </div>
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input type="radio" class="custom-control-input" name="changeable" id="changeable0" value="0" {{$site->changeable == '0' ? 'checked' : ''}}>
                                            <label class="custom-control-label" for="changeable0">否</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>附加内容</label>
                                    <textarea class="form-control"  name="ext" id="ext" rows="7">{!! $site->ext !!}</textarea>
                                </div>
                                <div class="form-group">
                                    <label>分类内容</label>
                                    <textarea class="form-control"  name="categories" id="categories" rows="7">{!! $site->categories !!}</textarea>
                                </div>
                        </form>
                        <!-- END FORM-->
                    </div>
                </div>
                <!-- END PORTLET-->
            </div>
        </div>
        <!-- END PAGE BASE CONTENT -->
    </div>
    <!-- END CONTENT BODY -->
@endsection
@section('script')
    <script type="text/javascript">
    
        // ajax同步提交
        function do_submit() {
            var _token = '{{csrf_token()}}';
            var id = '{{$site->id}}';
            var site = $('#site').val();
            var name = $('#name').val();
            var api = $('#api').val();
            var jar = $('#jar').val();
            var playUrl = $('#playUrl').val();
            var sort = $('#sort').val();
            var type = $("input:radio[name='type']:checked").val();
            var searchable = $("input:radio[name='searchable']:checked").val();
            var quickSearch = $("input:radio[name='quickSearch']:checked").val();
            var filterable = $("input:radio[name='filterable']:checked").val();
            var changeable = $("input:radio[name='changeable']:checked").val();
            var ext = $('#ext').val();
            var categories = $('#categories').val();
            
            $.ajax({
                type: "POST",
                url: "{{url('admin/editSite')}}",
                async: false,
                data: {_token:_token, id:id, site: site, type:type, name:name, api:api, jar:jar, playUrl:playUrl, sort:sort, searchable:searchable, quickSearch:quickSearch, filterable:filterable, changeable:changeable, ext:ext, categories:categories},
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
                                        window.location.href = '{{url('admin/sitesList')}}';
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