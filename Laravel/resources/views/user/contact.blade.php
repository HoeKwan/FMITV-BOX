@extends('user.layouts')
@section('css')
@endsection
@section('content')
    <div class="container-fluid p-t-15">
        <div class="row">
            <div class="col-md-12 wow fadeInUp animated" style="animation-duration: 1500ms;">
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">联系客服</div>
                        <div class="card-actions">
                            <button class="btn btn-sm btn-outline-info m-r-5" onclick="contact()">提交</button>
                        </div>
                    </div>
                    <div class="card-body">
                        <ul class="lyear-timeline lyear-timeline-left">
                            <li class="lyear-timeline-item">
                                <div class="lyear-timeline-item-dot">
                                    <span class="badge badge-danger"></span>
                                </div>
                                <div class="lyear-timeline-item-content">
                                    <p class="mb-1"><strong>温馨提示</strong></p>
                                    <p class="mb-3">询问问题时附上截图以便确认问题。</p>
                                </div>
                            </li>
                        </ul>
                        @if (!$contactList->isEmpty())
                            @foreach ($contactList as $reply)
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
                                                <p class="mb-1"><strong>管理员</strong></p>
                                            @else
                                                <p class="mb-1"><strong>我</strong></p>
                                            @endif
                                            <p class="mb-0">{!! $reply->content !!}</p>
                                            <p><time class="mb-3">{{$reply->created_at}}</time></p>
                                        </div>
                                    </li>
                                </ul>
                            @endforeach
                            <div class="pagination justify-content-center m-t-15 m-b-15">{{ $contactList->links() }}</div>
                        @endif
                        <div class="form-row m-t-15 p-t-15">
                            <div class="col-12 col-md-4 mb-3">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text">系统</div>
                                    </div>
                                    <select class="form-control" id="system" onChange="changeSYS()" required>
                                        <option value="" selected>请选择...</option>
                                        <option value="1">Windows</option>
                                        <option value="2">MacOS</option>
                                        <option value="3">Android</option>
                                        <option value="4">IOS</option>
                                        <option value="5">Linux</option>
                                        <option value="6">其他系统</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-12 col-md-8 mb-3">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text">客户端</div>
                                    </div>
                                    <select class="form-control" id="client" onChange="showLog()" required>
                                        <option value="" selected>请先选择系统...</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="m-t-15">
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
        today=new Date();
        var hour=today.getHours();
        if (hour<=9) {
                $.confirm({
                        title: '提示',
                        content: hour + "点非工作时间，客服无法及时回复。",
                        type: 'red',
                        buttons: {
                                confirm: {
                                        text: '确定',
                                        btnClass: 'btn-blue'
                                }
                         }
                });
        }
        // 百度富文本编辑器
        var ue = UE.getEditor('editor', {
            toolbars:[['source','undo','redo','bold','italic','underline','insertimage','lineheight','fontfamily','fontsize','justifyleft','justifycenter','justifyright','justifyjustify','insertorderedlist','insertunorderedlist','forecolor','backcolor','link','unlink']],
            wordCount:true,                //关闭字数统计
            elementPathEnabled : false,    //是否启用元素路径
            maximumWords:100,              //允许的最大字符数
            initialContent:'',             //初始化编辑器的内容
            initialFrameWidth:null,        //初始化宽度
            autoClearinitialContent:false, //是否自动清除编辑器初始内容
            zIndex:1,              //层级
        });
      
        // 联系客服
        function contact() {
            var content = UE.getEditor('editor').getContent();
            var systemOPT=$("#system option:selected");
            var clientOPT=$("#client option:selected");
            var systemText = systemOPT.text();
            var clientText = clientOPT.text();
            var systemValue = systemOPT.val();
            var clientValue = clientOPT.val();

            if (content == "" || content == undefined || systemValue == "" || systemValue == undefined || clientValue == "" || clientValue == undefined) {
                $.notify({
                    message: '您未填写或选择内容',
                },{
                    type: 'danger',
                    allow_dismiss: false,
                    placement: {
                    	from: "top",
                    	align: "center"
                    },
                    delay: 2000,
                    offset: 70,
                    z_index: 1
                });
                return false;
            }
            $.alert({
                title: '警告',
                content: '<div class="form-group p-1 mb-0">' + 
                 '  <label class="control-label">现在没有客服回复，谢谢。</label>' +
                 '</div>',
                type: 'red',
        autoClose: 'cancelAction|9000',
        escapeKey: 'cancelAction',
                buttons: {
                    confirm: {
                        text: '确定',
                        btnClass: 'btn-danger',
                        action: function() {
                            var input = this.$content.find('input#confirm-ask');
                            $.post("{{url('contact')}}", {_token:'{{csrf_token()}}', content:"<p>设备系统：" + systemText + "</p>" + "<p>客户端：" + clientText + "</p>" + content}, function(ret) {
                                if (ret.status == 'success') {
                                    $.alert({title: '提示',content: ret.message,type: 'green',buttons: {confirm: {text: '确定',btnClass: 'btn-primary',action: function() {window.location.reload();}}}});
                                }
                            });
                        }
                    },
                    cancelAction: {
                        text: '取消',
                        btnClass: 'btn-default'
                    }
                }
            });
        }
           
        
        // 判断IOS
        function changeSYS() {
            var system = document.getElementById("system");
            var client = document.getElementById("client");
            client.options.length = 0;
            if (system.selectedIndex == 3) {
                client.options.add(new Option("请选择", "", false, true));
                client.options.add(new Option("APP端", "1"));
                client.options.add(new Option("网页端 ", "2"));
            } else {
                client.options.add(new Option("请选择", "", false, true));
                client.options.add(new Option("网页端 ", "1"));
            }
        } 
        
        setInterval(function () {
            var latestTime = '{{$latestTime}}';
            
            if (latestTime.length != 0) {
                $.post("{{url('contact')}}", {_token:'{{csrf_token()}}',_upTime:true}, function(ret) {
                    if (ret.status == 'success') {
                        var oldTime = new Date(latestTime).getTime();
                        var newTime = new Date(ret.data).getTime();
                        if (oldTime != newTime) {
                            location.reload(true)
                        }
                    }
                });
            }

        }, 7000);
    </script>
@endsection
