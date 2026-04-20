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
                        <div class="card-title">发送邮件</div>
                        <div class="card-actions">
                            <div class="btn-group">
                                <button class="btn btn-sm btn-outline-info" type="button" onclick="do_submit()"> 提交 </button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <!-- BEGIN FORM-->
                        <form action="{{url('admin/sendMailtoUser')}}" method="post" enctype="multipart/form-data" class="form-horizontal">
                            <div class="form-group">
                                <label class="control-label col-md-2">收件人</label>
                                <div class="col-md-6">
                                    <input type="text" class="form-control" name="user" id="user" value="{{$user->username}}" disabled>
                                    <input type="hidden" name="id" value="{{$user->id}}">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-2">主题</label>
                                <div class="col-md-6">
                                    <input type="text" class="form-control" name="subject" id="subject" placeholder="" autofocus required>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-2">标题</label>
                                <div class="col-md-6">
                                    <input type="text" class="form-control" name="title" id="title" placeholder="" autofocus required>
                                    <input type="hidden" name="_token" value="{{csrf_token()}}">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-2">内容</label>
                                <div class="col-md-10">
                                    <script id="editor" type="text/plain" style="height:400px;"></script>
                                </div>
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
            toolbars:[['source','undo','redo','bold','italic','underline','insertimage','insertvideo','lineheight','fontfamily','fontsize','justifyleft','justifycenter','justifyright','justifyjustify','insertorderedlist','insertunorderedlist','forecolor','backcolor','link','unlink']],
            wordCount:true,                //关闭字数统计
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
            var id = '{{$user->id}}';
            var title = $('#title').val();
            var subject = $('#subject').val();
            var content = UE.getEditor('editor').getContent();

            $.ajax({
                type: "POST",
                url: "{{url('admin/sendMailtoUser')}}",
                async: false,
                data: {_token:_token, id:id, title: title, subject:subject, content:content},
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
                                        window.location.href = '{{url('admin/userList')}}';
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