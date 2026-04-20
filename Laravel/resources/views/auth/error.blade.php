@extends('auth.layouts')
@section('title', '拒绝访问')
@section('css')
<style>
.error-h1 {
    font-weight: 700;
    text-shadow: 4px 4px 0 #f5f6fa, 6px 6px 0 #868e96;
    color: #868e96;
}
</style>
@endsection
@section('content')
    <!-- BEGIN LOGIN FORM -->
    <div class="login-form" id="login-form">
        <div class="form-group has-feedback feedback-left">
            <h1 class="error-h1">拒绝访问</h1>
        </div>
        <div class="form-group">
            <h5 class="mb-5 mt-3 text-gray">{!! $message !!}</h5>
        </div>
        <div class="form-group">
            <a href="/" class="btn btn-block btn-primary">返回首页</a>
        </div>
    </div>
@endsection
@section('script')
@endsection