@extends('user.layouts')
@section('css')
<link rel="stylesheet" href="/assets/main/css/malio.css">
@endsection
@section('content')
    <div class="container-fluid p-t-15">
        <div class="row">
            <div class="col-sm-6 col-lg-3 fadeInUp animated" style="animation-duration: 1500ms; animation-delay: 500ms;">
                <div class="card bg-info">
                    <div class="card-body clearfix" onclick="skip('store');">
                        <div class="flex-box">
                            <span class="img-avatar img-avatar-48 bg-translucent"><i class="mdi mdi-av-timer fs-22"></i></span>
                            <span class="fs-22 lh-22">@if($expireDays > 10000) 无限期 @elseif(date('Y-m-d') > Auth::user()->expire_time) 已过期 @else 剩余 {{$expireDays}} 天@endif</span>
                        </div>
                        <div class="text-right"><small>有效期至： @if(date('Y-m-d') > Auth::user()->expire_time) 已过期 @else {{Auth::user()->expire_time}} @endif</small></div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3 fadeInUp animated" style="animation-duration: 1500ms; animation-delay: 800ms;">
                <div class="card bg-danger">
                    <div class="card-body clearfix">
                        <div class="flex-box">
                            <span class="img-avatar img-avatar-48 bg-translucent"><i class="mdi mdi-lan fs-22"></i></span>
                            <span class="fs-22 lh-22">最后使用</span>
                        </div>
                        <div class="text-right">{{date("Y-m-d H:i:s",Auth::user()->last_login)}}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 fadeInLeft animated" style="animation-duration: 1500ms; animation-delay: 500ms;">
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">公告</div>
                    </div>
                    <div class="card-body" style="height: 375px;">
                        @if($notice){!!$notice->content!!}@else暂无公告@endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script src="/assets/main/plugins/clipboardjs/clipboard.min.js" type="text/javascript"></script>
    <script src="/assets/main/plugins/echarts/echarts.min.js" type="text/javascript"></script>
    <script type="text/javascript" src="/assets/main/js/Chart.min.js"></script>
    <script type="text/javascript">
        // 跳转
        function skip(url) {
            window.location.href = url;
        }
    </script>
    <script type="text/javascript">
        // 复制链接
        var clipboard = new Clipboard('.copyLink');
        clipboard.on('success', function(e) {
            $.notify({
                message: '成功复制，请粘贴至客户端内订阅使用',
            },{
                type: 'success',
                allow_dismiss: false,
                placement: {
                	from: "top",
                	align: "center"
                },
                delay: 2000,
                offset: 70,
                z_index: 1
            });
        });
        clipboard.on('error', function(e) {
            console.log(e);
        });
    </script>
@endsection
