@extends('auth.layouts')
@section('title', '重置密码')
@section('css')
@endsection
@section('content')
    @if (Session::get('successMsg'))
        <div class="alert alert-success">
            <span> {{Session::get('successMsg')}} </span>
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            <span> {{$errors->first()}} </span>
        </div>
    @endif
    <form class="was-validated" action="{{url('resetPassword')}}" method="post" style="display: block;">
        @if(\App\Components\Helpers::systemConfig()['is_reset_password'])
            <div class="form-group">
                <input class="form-control" type="text" autocomplete="off" placeholder="请输入用户名" name="username" value="{{Request::old('username')}}" required autofocus />
                <input type="hidden" name="_token" value="{{csrf_token()}}" />
            </div>
        @else
            <div class="alert alert-danger">
                <span>系统维护中</span>
            </div>
        @endif
        <div class="form-actions">
            @if(\App\Components\Helpers::systemConfig()['is_reset_password'])
                <button type="submit" class="btn btn-block btn-primary">提 交</button>
            @endif
            <button type="button" class="btn btn-block btn-danger" onclick="login()">返 回</button>
        </div>
    </form>
@endsection
@section('script')
    <script type="text/javascript">
        // 登录
        function login() {
            window.location.href = '{{url('login')}}';
        }
    </script>
@endsection