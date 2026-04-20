@extends('admin.layouts')
@section('css')
@endsection
@section('content')
    <div class="container-fluid p-t-15">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">联系客服</div>
                        <div class="card-actions">
                            <button class="btn btn-sm btn-outline-info m-r-5" onclick="replyTicket()">提交</button>
                        </div>
                    </div>
                    <div class="card-body">
                        @if (!$replyList->isEmpty())
                            @foreach ($replyList as $reply)
                                <ul class="lyear-timeline lyear-timeline-left">
                                    <li class="lyear-timeline-item">
                                        <div class="lyear-timeline-item-dot">
                                            @if($reply->user->is_admin)
                                                <span class="badge badge-success"></span>
                                            @else
                                                <span class="badge badge-info"></span>
                                            @endif
                                        </div>
                                        <div class="lyear-timeline-item-content text-wrap text-break">
                                            @if($reply->user->is_admin)
                                                <a href="{{url('admin/userList?id=' . $reply->user->id)}}" class="mb-1"><strong>{{$reply->user->username}}</strong></a>
                                            @else
                                                <a href="{{url('admin/userList?id=' . $reply->user->id)}}" class="mb-1"><strong>{{empty($reply->user) ? '【账号已删除】' : $reply->user->username}}</strong></a>
                                            @endif
                                            <p class="mb-0">{!! $reply->content !!}</p>
                                            <p><time class="mb-3">{{$reply->created_at}}</time></p>
                                        </div>
                                    </li>
                                </ul>
                            @endforeach
                        <div class="pagination justify-content-center m-t-15 m-b-15">{{ $replyList->appends(['id' => $user_id])->links() }}</div>
                        @endif
                        <div class="m-t-15 p-t-15">
                            <script id="editor" type="text/plain" style="padding-bottom:10px;"></script>
                        </div>
                    </div>
                </div>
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
            toolbars:[['source','undo','redo','bold','italic','underline','insertimage','lineheight','fontfamily','fontsize','justifyleft','justifycenter','justifyright','justifyjustify','insertorderedlist','insertunorderedlist','forecolor','backcolor','link','unlink']],
            wordCount:true,                //字数统计
            elementPathEnabled : false,    //是否启用元素路径
            maximumWords:100,              //允许的最大字符数
            initialContent:'',             //初始化编辑器的内容
            initialFrameWidth:null,        //初始化宽度
            autoClearinitialContent:false, //是否自动清除编辑器初始内容
            zIndex:1,              //层级
        });
      
        // 回复工单
        function replyTicket() {
            var content = UE.getEditor('editor').getContent();
            
            if (content == "" || content == undefined) {
                $.notify({
                    message: '您未填写工单内容',
                },{
                    type: 'danger',
                    allow_dismiss: false,
                    placement: {
                    	from: "top",
                    	align: "center"
                    },
                    delay: 2000,
                });
                return false;
            }
            $.alert({
                title: '提示',
                content: '确定提交工单？',
                type: 'orange',
                buttons: {
                    confirm: {
                        text: '确定',
                        btnClass: 'btn-warning',
                        action: function() {
                            $.post("{{url('admin/contactReply')}}", {_token:'{{csrf_token()}}', id:'{{$user_id}}', content:content}, function(ret) {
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
