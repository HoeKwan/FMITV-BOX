@extends('auth.layouts')
@section('title', '登入')
@section('css')
@endsection
@section('content')
    <!-- BEGIN LOGIN FORM -->
    <form class="login-form" id="login-form" method="post">
        @if($errors->any())
            <div class="alert alert-danger">
                <span> {!! $errors->first() !!} </span>
            </div>
        @endif
        @if (Session::get('regSuccessMsg'))
            <div class="alert alert-success">
                <button class="close" data-close="alert"></button>
                <span> {{Session::get('regSuccessMsg')}} </span>
            </div>
        @endif
        <div class="form-group input-group has-feedback feedback-left">
            <span class="mdi mdi-account form-control-feedback" aria-hidden="true"></span>
            <input type="text" placeholder="用户名" class="form-control"  autocomplete="off" name="username" id="username" value="{{Request::old('username')}}" required />
        </div>
        <div class="form-group has-feedback feedback-left">
            <span class="mdi mdi-lock form-control-feedback" aria-hidden="true"></span>
            <input type="password" placeholder="密码" class="form-control" id="password"
            name="password" value="{{Request::old('password')}}" required/>
            <input type="hidden" name="_token" value="{{csrf_token()}}" />
        </div>
        <div class="form-group">
            <div class="custom-control custom-checkbox float-left m-b-10">
                <input type="checkbox" class="custom-control-input" name="remember" id="remember" value="1">
                <label class="custom-control-label not-user-select" for="remember">记住我</label>
            </div>
            <button type="button" onclick="window.location.href='{{url('resetPassword')}}';" class="btn btn-xs btn-info float-right m-b-10">忘记密码</a>
        </div>
        <div class="form-group">
            <button type="submit" class="btn btn-block btn-primary" id="login">登 入</button>
        </div>
        @if(\App\Components\Helpers::systemConfig()['is_register'])
        <div class="form-group">
            <a class="btn btn-block btn-danger" href="{{url('register')}}">注 册</a>
        </div>
        @endif
    </form>
@endsection
@section('script')
@endsection