@extends('admin.layouts')
@section('meta')
<meta name="viewport" content="width=device-width, initial-scale=0.62,user-scalable=no" />
@endsection
@section('content')
    <div class="container-fluid p-t-15" style="min-width: 620px;">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <header class="card-header">
                        <div class="card-title">频道管理</div>
                    </header>
                    <div class="card-body ">
                        <div class="row m-b-15">
                            <div class="col-12">
                                <form class="form-inline" method="post">
                                    <div class="input-group">
                                        <input type="hidden" id="showindextype" name="showindex" value=""/>
                                        <input type="hidden" id="typename0" name="typename0" value=""/>
                                        <div class="input-group-prepend">
                                            <div class="input-group-text">分类管理：</div>
                                        </div>
                                        <input class="form-control" id="typename" type="text" size="10" name="category" value="" placeholder="分类名称"/>
                                        <input class="form-control" id="typepass" type="text" size="10" name="cpass" value="" placeholder="分类密码"/>
                                        <div class="input-group-prepend">
                                            <button class="btn btn-outline-secondary" type="button" onclick="updatecate('add')">增加分类</button>
                                            <button class="btn btn-outline-secondary" type="button" onclick="updatecate('del')">删除分类</button>
                                            <button class="btn btn-outline-secondary" type="button" onclick="updatecate('edit')">修改分类</button>
                                            <button class="btn btn-outline-secondary" type="button" onclick="updatecate('top')">移至最上</button>
                                            <button class="btn btn-outline-secondary" type="button" onclick="updatecate('up')">上移分类</button>
                                            <button class="btn btn-outline-secondary" type="button" onclick="updatecate('down')">下移分类</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        @if ($categorytype != 'web')
                            <div class="row m-b-15">
                                <div class="col-12">
                                    <div class="input-group m-b-15">
                                        <div class="input-group-prepend">
                                            <div class="input-group-text">UA：</div>
                                        </div>
                                        <input type="text" class="form-control" id="live_ua" value="{{\App\Components\Helpers::systemConfig()['live_ua']}}">
                                        <div class="input-group-prepend">
                                            <button class="btn btn-outline-secondary" type="button" onclick="setLiveConfig('live_ua')">修改</button>
                                        </div>
                                    </div>
                                    <div class="input-group m-b-15">
                                        <div class="input-group-prepend">
                                            <div class="input-group-text">EPG接口：</div>
                                        </div>
                                        <input type="text" class="form-control" id="live_epg_url" value="{{\App\Components\Helpers::systemConfig()['live_epg_url']}}">
                                        <div class="input-group-prepend">
                                            <button class="btn btn-outline-secondary" type="button" onclick="setLiveConfig('live_epg_url')">修改</button>
                                        </div>
                                    </div>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <div class="input-group-text">台标LOGO接口：</div>
                                        </div>
                                        <input type="text" class="form-control" id="live_logo_url" value="{{\App\Components\Helpers::systemConfig()['live_logo_url']}}">
                                        <div class="input-group-prepend">
                                            <button class="btn btn-outline-secondary" type="button" onclick="setLiveConfig('live_logo_url')">修改</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="row m-b-15">
                                <div class="col-12">
                                    <div class="input-group m-b-15">
                                        <div class="input-group-prepend">
                                            <div class="input-group-text">EPG接口：</div>
                                        </div>
                                        <input type="text" class="form-control" id="live_epg_url" value="{{\App\Components\Helpers::systemConfig()['live_epg_url']}}">
                                        <div class="input-group-prepend">
                                            <button class="btn btn-outline-secondary" type="button" onclick="setLiveConfig('live_epg_url')">修改</button>
                                        </div>
                                    </div>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <div class="input-group-text">台标LOGO接口：</div>
                                        </div>
                                        <input type="text" class="form-control" id="live_logo_url" value="{{\App\Components\Helpers::systemConfig()['live_logo_url']}}">
                                        <div class="input-group-prepend">
                                            <button class="btn btn-outline-secondary" type="button" onclick="setLiveConfig('live_logo_url')">修改</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
                <div class="card">
                    <header class="card-header">
                        <div class="card-title">频道列表</div>
                        <div class="card-actions">
                            <button class="btn btn-sm btn-outline-info m-r-5"  id="updatesrc" onclick="updatesrc()">提交</button>
                        </div>
                    </header>
                    <div class="card-body">
                        <form id="srcform" method="post">
                            <div class="row m-b-15">
                                <div class="col-12">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <div class="input-group-text">字符替换：</div>
                                        </div>
                                        <input type="text" class="form-control" id="substr" placeholder="源字符">
                                        <div class="input-group-prepend">
                                            <div class="input-group-text">-></div>
                                        </div>
                                        <input type="text" class="form-control" id="replacestr" placeholder="替换字符">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-4 col-md-3 col-xl-2 d-flex flex-column">
                                    <label class="text-center badge badge-light pt-3 pb-3">分类列表</label>
                                    <div class="nav nav-pills flex-column mx-auto" aria-orientation="vertical">
                                        @foreach($category as $cate)
                                        <div class="form-inline d-flex justify-content-between m-b-5">
											<div class="custom-control custom-checkbox mt-2 mb-2 ml-2">
                                                <input type="checkbox" class="custom-control-input" name="check{{$cate->id}}" id="check{{$cate->id}}" onclick='checkcate("{{$cate->id}}")' @if($cate->enable == '1') checked @endif>
                                                <label class="custom-control-label" for="check{{$cate->id}}"></label>
                                            </div>
                                            <a class="nav-link text-center flex-fill" data-toggle="pill" aria-selected="true" id="{{$cate->name}}" onclick="showlist('{{$cate->name}}')">{{$cate->name}}</a>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                                <div class="col-8 col-md-9 col-xl-10">
                                        <input type="hidden" id="category" name="category" value=""/>
                                        <input type="hidden" id="showindex" name="showindex" value=""/>
                                        <div class="w-100">
                                            <textarea class="form-control text-nowrap overflow-auto" id="srclist" name="srclist" rows="35" placeholder="节目列表"></textarea>
                                        </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script type="text/javascript">
        var cname=[];
        var cpass=[];
        
        @foreach($category as $cate)
            cname['{{$cate->name}}']='{{$cate->name}}';cpass['{{$cate->name}}']='{{$cate->psw}}';
        @endforeach
        
        function setLiveConfig(func) {
            
            var value = $('#'+func).val();
            
            $.post("{{url('admin/setConfig')}}", {
                _token: '{{csrf_token()}}',
                name: func,
                value: value
            }, function (ret) {
                if (ret.status == 'success') {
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
                    });
                } else {
                    window.location.reload();
                }
            });
        }
        
        function showlist(index) {
            $("#srclist").val("正在加载中...");
            $("#srclist").load("/admin/showChannel?category="+index,function(data){
                $("#srclist").val(data);
            });
            $("#typename").val(cname[index]);
            $("#typename0").val(cname[index]);
            $("#typepass").val(cpass[index]);
            $("#category").val(cname[index]);
            $("#showindex").val(index);
            $("#showindextype").val(index);
            $(".nav-link").removeClass("active");
            $("#"+index).addClass("active");
            showindex=index;
        }
        
        function checkcate(id) {
            var categorytype = '{{$categorytype}}';
            var status = $("input[name='check" + id + "']").is(':checked');
            
            $.post("{{url('admin/ChannelList')}}", {
                _token: '{{csrf_token()}}',
                operation: 'checkcate',
                categorytype: categorytype,
                status: status,
                category: id
            }, function (ret) {
                if (ret.status == 'success') {
                    showindex=ret.showindex;
                    showlist(showindex);
                    $.notify({message: ret.message,},{type: 'success',allow_dismiss: false,placement: {from: "top",align: "center"},delay: 2000,});
                } else {
                    window.location.reload();
                }
            });
        }
        
        function updatecate(func) {
            var categorytype = '{{$categorytype}}';
            var typename0 = $("#typename0").val();
            var typename = $("#typename").val();
            var typepass = $("#typepass").val();
            var messages = {
                'add': '确定增加分类？',
                'del': '确定删除分类？',
                'edit': '确定修改分类？',
                'up': '确定上移分类？',
                'down': '确定下移分类？',
                'top': '确定置顶分类？'
            };
            var content = messages[func] || '未知操作';
            
            $.alert({
                title: '提示',
                content: content,
                type: 'orange',
                buttons: {
                    confirm: {
                        text: '确定',
                        btnClass: 'btn-warning',
                        action: function() {
                            $.post("{{url('admin/ChannelList')}}", {
                                _token: '{{csrf_token()}}',
                                operation: func,
                                categorytype: categorytype,
                                category: typename,
                                category0: typename0,
                                cpass: typepass
                            }, function(ret) {
                                if (ret.status == 'success') {
                                    $.alert({title: '提示',content: ret.message,type: 'green',buttons: {confirm: {text: '确定',btnClass: 'btn-primary',action: function() {window.location.reload();}}}});
                                } else if (ret.status == 'fail') {
                                    $.notify({message: ret.message,},{type: 'danger',allow_dismiss: false,placement: {from: "top",align: "center"},delay: 2000,});
                                } else {
                                    window.location.reload();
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
        
        function updatesrc() {
            var category = $("#category").val();
            var showindex = $("#showindex").val();
            var srclist = $("#srclist").val();
            var substr = $("#substr").val();
            var replacestr = $("#replacestr").val();
            
            
            $.post("{{url('admin/ChannelList')}}", {
                _token: '{{csrf_token()}}',
                operation: 'srclist',
                category: category,
                showindex: showindex,
                substr: substr,
                replacestr: replacestr,
                srclist: srclist
            }, function (ret) {
                if (ret.status == 'success') {
                    showindex=ret.showindex;
                    showlist(showindex);
                    $("#substr").val('');
                    $("#replacestr").val('');
                    $.notify({message: ret.message,},{type: 'success',allow_dismiss: false,placement: {from: "top",align: "center"},delay: 2000,});
                } else {
                    window.location.reload();
                }
            });
        }
    </script>
@endsection