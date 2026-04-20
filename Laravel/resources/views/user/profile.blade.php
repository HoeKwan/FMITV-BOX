@extends('user.layouts')
@section('css')
@endsection
@section('content')
    <div class="container-fluid p-t-15">
        <div class="row">
            <div class="col-md-12">
                @if (Session::has('successMsg'))
                    <div class="alert alert-success alert-dismissable">
                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true"></button>
                        {{Session::get('successMsg')}}
                    </div>
                @endif
                @if($errors->any())
                    <div class="alert alert-danger">
                        <span> {{$errors->first()}} </span>
                    </div>
                @endif
                <div class="row">
                    <div class="col-md-12">
                        <div class="card fadeInLeft animated" style="animation-duration: 1500ms; animation-delay: 0;">
                            <div class="card-header">
                                <div class="card-title">修改密码</div>
                            </div>
                            <div class="card-body">
                                <form action="{{url('profile')}}" method="post" enctype="multipart/form-data" class="form-bordered">
                                    <div class="form-group">
                                        <label class="control-label">旧密码</label>
                                        <input type="password" class="form-control" name="old_password" id="old_password" autofocus required />
                                        <input type="hidden" name="_token" value="{{csrf_token()}}" />
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label">新密码</label>
                                        <input type="password" class="form-control" name="new_password" id="new_password" required />
                                    </div>
                                    <div class="form-group">
                                        <button type="submit" class="btn btn-outline-success">提交修改</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="card fadeInLeft animated" style="animation-duration: 1500ms; animation-delay: 500ms;">
                            <div class="card-header">
                                <div class="card-title">登录记录（最近10次）</div>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                        <tr>
                                            <th> IP </th>
                                            <th> 地区 </th>
                                            <th> 登录时间 </th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                            @if($loginlist->isEmpty())
                                                <tr>
                                                    <td colspan="3" style="text-align: center;">暂无数据</td>
                                                </tr>
                                            @else
                                                @foreach($loginlist as $vo)
                                                    <tr>
                                                        <td> {{$vo->ip}} </td>
                                                        <td> {{$vo->area}} </td>
                                                        <td> {{$vo->created_at}} </td>
                                                    </tr>
                                                @endforeach
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>>
    </div>
@endsection
@section('script')
@endsection