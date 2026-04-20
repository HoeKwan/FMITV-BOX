@extends('admin.layouts')
@section('css')
@endsection
@section('content')
    <div class="container-fluid p-t-15">
        <div class="row">
            <div class="col-md-4">
                <div class="card">
                    <header class="card-header">
                        <div class="card-title">生成邀请码</div>
                        <ul class="card-actions">
                                <button type="submit" class="btn btn-xs btn-outline-info" onclick="makeInvite()"><i class="mdi mdi-shape-circle-plus"></i>生成</button>
                        </ul>
                    </header>
                    <div class="card-body">
                        <div class="alert alert-info">
                            <i class="fa fa-warning"></i>
                            每次仅生成 <strong> 1 </strong> 枚邀请码
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-8">
                <div class="card">
                    <header class="card-header">
                        <div class="card-title">邀请码列表</div>
                        <ul class="card-actions">
                                <button type="submit" class="btn btn-xs btn-outline-info" onclick="exportInvite()"><i class="mdi mdi-download"></i>批量导出</button>
                        </ul>
                    </header>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th> # </th>
                                        <th> 邀请码 </th>
                                        <th> 使用者 </th>
                                        <th> 状态 </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if($inviteList->isEmpty())
                                        <tr>
                                            <td colspan="6" style="text-align: center;">暂无数据</td>
                                        </tr>
                                    @else
                                        @foreach($inviteList as $invite)
                                            <tr>
                                                <td> {{$invite->id}} </td>
                                                <td> <a href="javascript:;" class="copyLink" data-clipboard-text="{{$invite->code}}">{{$invite->code}}</a> </td>
                                                <td> {{empty($invite->user) ? '' : $invite->user->username}} </td>
                                                <td>
                                                    @if($invite->status == '0')
                                                        <span class="badge badge-success-light"> 未使用 </span>
                                                    @elseif($invite->status == '1')
                                                        <span class="badge badge-danger-light"> 已使用 </span>
                                                    @else
                                                        <span class="badge badge-light-light"> 已过期 </span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>
                        </div>
                        <div class="m-l-5" role="status" aria-live="polite">共 {{$inviteList->total()}} 个邀请码</div>
                        <div class="pagination no-gutters float-right">{{ $inviteList->links() }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script src="/assets/main/plugins/clipboardjs/clipboard.min.js" type="text/javascript"></script>
    <script type="text/javascript">
        // 生成邀请码
        function makeInvite() {
            var _token = '{{csrf_token()}}';

            $.ajax({
                type: "POST",
                url: "{{url('admin/makeInvite')}}",
                async: false,
                data: {_token:_token},
                dataType: 'json',
                success: function (ret) {
                    $.alert({
                        title: '提示',
                        content: ret.message,
                        type: 'green',
                        buttons: {
                            confirm: {
                                text: '确定',
                                btnClass: 'btn-primary',
                                action: function() {
                                    window.location.reload();
                                }
                            }
                        }
                    });
                }
            });

            return false;
        }

        // 导出邀请码
        function exportInvite() {
            window.location.href = '{{url('admin/exportInvite')}}';
        }
        
        // 复制邀请码
        var clipboard = new Clipboard('.copyLink');
        clipboard.on('success', function(e) {
            $.notify({
                message: '成功复制',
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