@extends('admin.layouts')
@section('css')
    <link href="/assets/global/plugins/datatables/datatables.min.css" rel="stylesheet" type="text/css" />
    <link href="/assets/global/plugins/datatables/plugins/bootstrap/datatables.bootstrap.css" rel="stylesheet" type="text/css" />
@endsection
@section('content')
    <div class="container-fluid p-t-15">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">工单列表</div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                <tr>
                                    <th style="width: 10%;"> # </th>
                                    <th style="width: 35%;"> 账号 </th>
                                    <th style="width: 35%;"> 最后回复时间 </th>
                                    <th style="width: 20%;text-align: center;"> 状态 </th>
                                </tr>
                                </thead>
                                <tbody>
                                @if($contactList->isEmpty())
                                    <tr>
                                        <td colspan="4" style="text-align: center;">暂无数据</td>
                                    </tr>
                                @else
                                    @foreach($contactList as $key => $ticket)
                                        <tr>
                                            <td> {{$key + 1}} </td>
                                            <td>
                                                @if(empty($ticket->user->id))
                                                    【账号已删除】
                                                @else
                                                    <a href="{{url('admin/contactReply?id=') . $ticket->user->id}}" target="_blank">{{$ticket->user->username}}</a> </td> 
                                                    <td>{{$ticket->uptime($contact,$ticket->user->id)}}</td><td style="text-align: center;">
                                                        @if ($ticket->is_admin($contact,$ticket->user->id))
                                                            <span class="badge badge-info-light"> 已回复 </span>
                                                        @else
                                                            <span class="badge badge-danger-light"> 待处理 </span>
                                                        @endif
                                                    </td>
                                                @endif
                                        </tr>
                                    @endforeach
                                @endif
                                </tbody>
                            </table>
                        </div>
                        <div class="m-l-5" role="status" aria-live="polite">共 {{$contactList->total()}} 个工单</div>
                        <div class="pagination no-gutters float-right">{{ $contactList->links() }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script type="text/javascript">
        // 回复工单
        function reply(id) {
            window.location.href = '{{url('ticket/replyTicket?id=')}}' + id;
        }
    </script>
@endsection