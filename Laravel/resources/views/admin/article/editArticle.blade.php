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
                        <div class="card-title">修改文章</div>
                        <div class="card-actions">
                            <div class="btn-group">
                                <button class="btn btn-sm btn-outline-info" type="button" onclick="do_submit()"> 提交 </button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <!-- BEGIN FORM-->
                        <form action="{{url('admin/editArticle')}}" method="post" enctype="multipart/form-data" class="form-horizontal">
                            <div class="form-group">
                                <label for="type">类型</label>
                                <div class="input-group" id="type">
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input type="radio" class="custom-control-input" name="type" id="type1" value="1" {{$article->type == '1' ? 'checked' : ''}}>
                                        <label class="custom-control-label" for="type1">公告</label>
                                    </div>
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input type="radio" class="custom-control-input" name="type" id="type2" value="2" {{$article->type == '2' ? 'checked' : ''}}>
                                        <label class="custom-control-label" for="type2">更新日志</label>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>标题</label>
                                <input type="text" class="form-control" name="title" value="{{$article->title}}" id="title" placeholder="" autofocus required>
                                <input type="hidden" name="id" value="{{$article->id}}">
                                <input type="hidden" name="_token" value="{{csrf_token()}}">
                            </div>
                            <div class="form-group">
                                <label>内容</label>
                                <script id="editor" type="text/plain" style="height:400px;">{!! $article->content !!}</script>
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
    <script src="/assets/main/plugins/ueditorplus/ueditor.config.js" type="text/javascript" charset="utf-8"></script>
    <script src="/assets/main/plugins/ueditorplus/ueditor.all.js" type="text/javascript" charset="utf-8"></script>

    <script type="text/javascript">
        // 百度富文本编辑器
        var ue = UE.getEditor('editor', {
            toolbars:[['source','undo','redo','bold','italic','underline','insertimage','insertvideo','lineheight','fontfamily','fontsize','justifyleft','justifycenter','justifyright','justifyjustify','forecolor','backcolor','link','unlink','inserttable','insertorderedlist','insertunorderedlist']],
            wordCount:true,                //字数统计
            removeClass: false, //去掉冗余的class
            allowDivTransToP: false,
            elementPathEnabled : false,    //是否启用元素路径
            maximumWords:300,              //允许的最大字符数
            initialContent:'',             //初始化编辑器的内容
            initialFrameWidth:null,        //初始化宽度
            autoClearinitialContent:false, //是否自动清除编辑器初始内容
            zIndex:1,              //层级
        });
        
        // ajax同步提交
        function do_submit() {
            var _token = '{{csrf_token()}}';
            var id = '{{$article->id}}';
            var title = $('#title').val();
            var type = $("input:radio[name='type']:checked").val();
            var content = UE.getEditor('editor').getContent();

            $.ajax({
                type: "POST",
                url: "{{url('admin/editArticle')}}",
                async: false,
                data: {_token:_token, id:id, title: title, type:type, content:content},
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
                                        window.location.href = '{{url('admin/articleList')}}';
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