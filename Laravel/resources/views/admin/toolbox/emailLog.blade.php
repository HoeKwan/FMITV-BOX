@extends('admin.layouts')
@section('css')
@endsection
@section('content')
    <div class="container-fluid p-t-15">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">邮件投递记录</div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th> # </th>
                                        <th> 类型 </th>
                                        <th> 收信地址 </th>
                                        <th> 标题 </th>
                                        <th sytle="width: 200px;"> 内容 </th>
                                        <th> 投递时间 </th>
                                        <th> 投递状态 </th>
                                    </tr>
                                </thead>
                                <tbody>
                                @if($list->isEmpty())
                                    <tr>
                                        <td colspan="7" style="text-align: center;">暂无数据</td>
                                    </tr>
                                @else
                                    @foreach($list as $vo)
                                        <tr>
                                            <td> {{$vo->id}} </td>
                                            <td> {{$vo->type == 1 ? 'Email' : 'serverChan'}} </td>
                                            <td> {{$vo->address}} </td>
                                            <td> {{$vo->title}} </td>
                                            <td sytle="width: 200px;"> {{Str::limit($vo->content, 20)}} @if(strlen($vo->content) > 20) <a href="#!" data-toggle="tooltip" data-original-title="{{$vo->content}}">更多</a> @endif</td>
                                            <td> {{$vo->created_at}} </td>
                                            <td>
                                                @if($vo->status < 0)
                                                    <span class="badge badge-danger-light"> {{Str::limit($vo->error, 20)}} </span>
                                                @elseif($vo->status > 0)
                                                    <labe class="badge badge-success-light">投递成功</labe>
                                                @else
                                                    <span class="badge badge-secondary"> 等待投递 </span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                @endif
                                </tbody>
                            </table>
                        </div>
                        <div class="m-l-5" role="status" aria-live="polite">共 {{$list->total()}} 条记录 </div>
                        <div class="pagination no-gutters float-right">{{ $list->links() }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
@endsection
