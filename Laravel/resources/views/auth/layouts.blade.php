<!DOCTYPE html>
<!--[if IE 8]> <html lang="{{app()->getLocale()}}" class="ie8 no-js"> <![endif]-->
<!--[if IE 9]> <html lang="{{app()->getLocale()}}" class="ie9 no-js"> <![endif]-->
<!--[if !IE]><!-->
<html lang="{{app()->getLocale()}}">
<!--<![endif]-->
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no, minimal-ui" />
<title>@yield('title')</title>
<link rel="shortcut icon" href="{{asset('favicon.ico')}}" />
<meta name="renderer" content="webkit" />
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-touch-fullscreen" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="default">
<link rel="stylesheet" type="text/css" href="/assets/main/css/materialdesignicons.min.css">
<link rel="stylesheet" type="text/css" href="/assets/main/css/bootstrap.min.css">
<link rel="stylesheet" type="text/css" href="/assets/main/css/animate.min.css">
<link rel="stylesheet" type="text/css" href="/assets/main/css/style.min.css">
<link href="/assets/login/css/login.css?t={{time()}}" rel="stylesheet" >
@yield('css')
<link rel="stylesheet" href="/assets/main/js/jquery-confirm/jquery-confirm.min.css">
</head>

<body scroll="no" class="center-vh" style="overflow-x:hidden;overflow-y:hidden">
    <div class="col-11 col-sm-6 col-md-5 col-lg-4 col-xl-3 bg-translucent p-2 form__content">
        <div class="flex-box login-box">
                <div class="login-top bg-white waveAnimation text-white">
                    <div class="waveWrapperInner bgTop">
                        <div class="wave waveTop" style="background-image: url('/assets/login/images/wave-top.png')"></div>
                    </div>
                    <div class="waveWrapperInner bgMiddle">
                        <div class="wave waveMiddle" style="background-image: url('/assets/login/images/wave-mid.png')"></div>
                    </div>
                    <div class="waveWrapperInner bgBottom">
                        <div class="wave waveBottom" style="background-image: url('/assets/login/images/wave-bot.png')"></div>
                    </div>
                    <h6 class="text-left">
                        <span id="Pcontents">欢迎使用</span>
                        <small class="text-right d-block align-self-end m-t-10">
                            -  <span id="Ptitle">{{\App\Components\Helpers::systemConfig()['website_name']}}</span>
                        </small>
                    </h6>
                </div>
                <div class="login-bottom">
                        <a class="text-center" href="{{url('/')}}">
                            <img class="w-50 h-50 m-b-15 m-b-15" src="/assets/images/logo-sidebar.png" alt="{{\App\Components\Helpers::systemConfig()['website_name']}}" />
                        </a>
                    @yield('content')
                    <footer class="text-center m-t-15 p-t-15">
                        <span>&copy; 2020-{{date("Y")}} <a href="{{url('/')}}">{{\App\Components\Helpers::systemConfig()['website_name']}}</a>. 版权所有.</span>
                    </footer>
                </div>
        </div>
    </div>
    <ul class="w3lsg-bubbles">
        <li></li>
        <li></li>
        <li></li>
        <li></li>
        <li></li>
        <li></li>
        <li></li>
        <li></li>
        <li></li>
        <li></li>
    </ul>
    <script type="text/javascript" src="/assets/main/js/jquery.min.js"></script>
    <script type="text/javascript" src="/assets/main/js/popper.min.js"></script>
    <script type="text/javascript" src="/assets/main/js/bootstrap.min.js"></script>
    <script type="text/javascript" src="/assets/main/js/perfect-scrollbar.min.js"></script>
    <script type="text/javascript" src="/assets/main/js/jquery.cookie.min.js"></script>
    <script type="text/javascript" src="/assets/main/js/main.min.js"></script>
    <script src="/assets/main/js/jquery-confirm/jquery-confirm.min.js"></script>
    <script src="/assets/main/js/bootstrap-notify.min.js"></script>
    <script src="https://sdk.jinrishici.com/v2/browser/jinrishici.js" charset="utf-8"></script>
    <script type="text/javascript">
      jinrishici.load(function(result) {
        var content = document.getElementById("Pcontents")
        var title = document.getElementById("Ptitle")
        content.innerText = result.data.content
        title.innerText = '《' + result.data.origin.title + '》'
      });
    </script>
    @yield('script')
</body>