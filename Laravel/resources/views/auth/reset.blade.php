@extends('auth.layouts')
@section('title', '重置密码')
@section('css')
@endsection
@section('content')
    <form class="was-validated" action="{{url(Request::getRequestUri())}}" method="post" style="display: block;">
        @if(Session::get('successMsg'))
            <div class="alert alert-success">
                <span> {{Session::get('successMsg')}} </span>
            </div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger">
                <span> {{$errors->first()}} </span>
            </div>
        @endif
        @if ($verify->status > 0 && count($errors) <= 0 && empty(Session::get('successMsg')))
            <div class="alert alert-danger">
                <span> 该链接已失效 </span>
            </div>
        @else
            <div class="form-title">
                <span class="form-title">设置新密码</span>
            </div>
            <div class="form-group">
                <input class="form-control" type="password" autocomplete="off" placeholder="请填入密码" name="password" value="" required />
                <input type="hidden" name="_token" value="{{csrf_token()}}" />
            </div>
            <div class="form-group">
                <input class="form-control" type="password" autocomplete="off" placeholder="请再次填入密码" name="repassword" value="" required />
            </div>
        @endif
        <div class="form-group">
            @if ($verify->status == 0)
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