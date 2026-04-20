<!DOCTYPE html>
<!--[if IE 8]> <html lang="{{app()->getLocale()}}" class="ie8 no-js"> <![endif]-->
<!--[if IE 9]> <html lang="{{app()->getLocale()}}" class="ie9 no-js"> <![endif]-->
<!--[if !IE]><!-->
<html lang="{{app()->getLocale()}}">
<!--<![endif]-->
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" />
<title>{{\App\Components\Helpers::systemConfig()['website_name']}}</title>
<link rel="shortcut icon" href="{{asset('favicon.ico')}}" />
<meta name="renderer" content="webkit" />

<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-touch-fullscreen" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="default">
<link rel="stylesheet" type="text/css" href="/assets/main/css/materialdesignicons.min.css">
<link rel="stylesheet" type="text/css" href="/assets/main/css/bootstrap.min.css">
<link rel="stylesheet" type="text/css" href="/assets/main/css/animate.min.css">
<link rel="stylesheet" type="text/css" href="/assets/main/css/style.min.css">
@yield('css')
<link rel="stylesheet" href="/assets/main/js/jquery-confirm/jquery-confirm.min.css">
<style>
.fab-container {
    position: fixed;
    bottom: 20px;
    right: 20px;
    z-index: 1000;
    display: flex;
    flex-direction: column;
    align-items: flex-end;
  }

  .fab {
    border-radius: 50%;
    width: 56px;
    height: 56px;
    box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
    position: relative;
    transition: background-color 0.3s ease;
  }

  .fab:hover {
    background-color: #2196F3;
  }

  .fab-menu {
    display: none;
    position: absolute;
    right: 0;
    bottom: 100%;
    transform-origin: center top;
  }

  .fab-menu.show {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    opacity: 1;
    animation: fadeInRight 0.75s;
    -webkit-animation: fadeInRight 0.75s;
  }

  .fab-menu.hide {
    opacity: 0;
    animation: fadeOutRight 0.75s;
    -webkit-animation: fadeOutRight 0.75s;
    animation-fill-mode: forwards;
  }

  .fab-menu button {
    margin-bottom: 10px;
    display: flex;
    align-items: center;
  }

  .mdi-rotate-90 {
    transform: rotate(90deg);
    transition: transform 0.75s ease; /* 添加过渡效果 */
  }

  /* 添加附加文字样式 */
  .fab-menu span {
    margin-left: 8px;
    white-space: nowrap; /* 防止文字换行 */
  }
</style>
</head>
  
<body>
<!--页面loading-->
<div id="lyear-preloader" class="loading">
  <div class="ctn-preloader">
    <div class="round_spinner">
      <div class="spinner"></div>
      <img src="/assets/images/logo.png">
    </div>
  </div>
</div>
<div class="fab-container fadeInRight animated" style="animation-duration: 1500ms; animation-delay: 500ms;">
  <button class="btn btn-primary btn-round fab">
    <i class='mdi mdi-view-headline'></i>
  </button>

  <div class="fab-menu">
    <button class="btn btn-secondary btn-round" onclick="window.location.href='/user'"><i class='mdi mdi-home'></i><span>首页</span></button>
    <button class="btn btn-secondary btn-round" onclick="window.location.href='{{url('contact')}}'"><i class='mdi mdi-comment-text-multiple-outline'></i><span>联系客服</span></button>
    <button class="btn btn-secondary btn-round" onclick="window.location.href='{{url('devicesList')}}'"><i class='mdi mdi-tablet-cellphone'></i><span>设备管理</span></button>
    <button class="btn btn-secondary btn-round" onclick="window.location.href='{{url('liveList')}}'"><i class='mdi mdi-television-box'></i><span>网页直播</span></button>
    <button class="btn btn-secondary btn-round" onclick="window.location.href='{{url('/apk/update.apk')}}'"><i class='mdi mdi-download'></i><span>下载安卓APK</span></button>
    <!-- 可以根据需要添加更多子菜单项 -->
  </div>
</div>
<!--页面loading end-->
<div class="lyear-layout-web">
  <div class="lyear-layout-container">
    <!--End 左侧导航-->
    
    <!--头部信息-->
    <header class="lyear-layout-header pl-0">
      
      <nav class="navbar scroll-to-top scroll-to-target" data-target="html">
      
        <div class="navbar-left">
      <div id="logo" class="sidebar-header">
        <a href="{{url('/')}}"><img style="max-height: 36px;" src="/assets/images/logo-sidebar.png" title="{{\App\Components\Helpers::systemConfig()['website_name']}}" alt="{{\App\Components\Helpers::systemConfig()['website_name']}}" /></a>
      </div>
        </div>
        
        <ul class="navbar-right d-flex align-items-center">
          <!--切换主题配色-->
		  <li class="dropdown dropdown-skin">
		    <span data-toggle="dropdown" class="mdi mdi-item"><i class="mdi mdi-palette"></i></span>
			<ul class="dropdown-menu dropdown-menu-right" data-stopPropagation="true">
              <li class="drop-title"><p>主题</p></li>
              <li class="drop-skin-li clearfix">
                <span class="inverse">
                  <input type="radio" name="site_theme" value="default" id="site_theme_1" checked>
                  <label for="site_theme_1"></label>
                </span>
                <span>
                  <input type="radio" name="site_theme" value="dark" id="site_theme_2">
                  <label for="site_theme_2"></label>
                </span>
                <span>
                  <input type="radio" name="site_theme" value="translucent" id="site_theme_3">
                  <label for="site_theme_3"></label>
                </span>
              </li>
			  <li class="drop-title"><p>LOGO</p></li>
			  <li class="drop-skin-li clearfix">
                <span class="inverse">
                  <input type="radio" name="logo_bg" value="default" id="logo_bg_1" checked>
                  <label for="logo_bg_1"></label>
                </span>
                <span>
                  <input type="radio" name="logo_bg" value="color_2" id="logo_bg_2">
                  <label for="logo_bg_2"></label>
                </span>
                <span>
                  <input type="radio" name="logo_bg" value="color_3" id="logo_bg_3">
                  <label for="logo_bg_3"></label>
                </span>
                <span>
                  <input type="radio" name="logo_bg" value="color_4" id="logo_bg_4">
                  <label for="logo_bg_4"></label>
                </span>
                <span>
                  <input type="radio" name="logo_bg" value="color_5" id="logo_bg_5">
                  <label for="logo_bg_5"></label>
                </span>
                <span>
                  <input type="radio" name="logo_bg" value="color_6" id="logo_bg_6">
                  <label for="logo_bg_6"></label>
                </span>
                <span>
                  <input type="radio" name="logo_bg" value="color_7" id="logo_bg_7">
                  <label for="logo_bg_7"></label>
                </span>
                <span>
                  <input type="radio" name="logo_bg" value="color_8" id="logo_bg_8">
                  <label for="logo_bg_8"></label>
                </span>
			  </li>
			  <li class="drop-title"><p>头部</p></li>
			  <li class="drop-skin-li clearfix">
                <span class="inverse">
                  <input type="radio" name="header_bg" value="default" id="header_bg_1" checked>
                  <label for="header_bg_1"></label>                      
                </span>                                                    
                <span>                                                     
                  <input type="radio" name="header_bg" value="color_2" id="header_bg_2">
                  <label for="header_bg_2"></label>                      
                </span>                                                    
                <span>                                                     
                  <input type="radio" name="header_bg" value="color_3" id="header_bg_3">
                  <label for="header_bg_3"></label>
                </span>
                <span>
                  <input type="radio" name="header_bg" value="color_4" id="header_bg_4">
                  <label for="header_bg_4"></label>                      
                </span>                                                    
                <span>                                                     
                  <input type="radio" name="header_bg" value="color_5" id="header_bg_5">
                  <label for="header_bg_5"></label>                      
                </span>                                                    
                <span>                                                     
                  <input type="radio" name="header_bg" value="color_6" id="header_bg_6">
                  <label for="header_bg_6"></label>                      
                </span>                                                    
                <span>                                                     
                  <input type="radio" name="header_bg" value="color_7" id="header_bg_7">
                  <label for="header_bg_7"></label>
                </span>
                <span>
                  <input type="radio" name="header_bg" value="color_8" id="header_bg_8">
                  <label for="header_bg_8"></label>
                </span>
				</li>
			  <li class="drop-title"><p>侧边栏</p></li>
			  <li class="drop-skin-li clearfix">
                <span class="inverse">
                  <input type="radio" name="sidebar_bg" value="default" id="sidebar_bg_1" checked>
                  <label for="sidebar_bg_1"></label>
                </span>
                <span>
                  <input type="radio" name="sidebar_bg" value="color_2" id="sidebar_bg_2">
                  <label for="sidebar_bg_2"></label>
                </span>
                <span>
                  <input type="radio" name="sidebar_bg" value="color_3" id="sidebar_bg_3">
                  <label for="sidebar_bg_3"></label>
                </span>
                <span>
                  <input type="radio" name="sidebar_bg" value="color_4" id="sidebar_bg_4">
                  <label for="sidebar_bg_4"></label>
                </span>
                <span>
                  <input type="radio" name="sidebar_bg" value="color_5" id="sidebar_bg_5">
                  <label for="sidebar_bg_5"></label>
                </span>
                <span>
                  <input type="radio" name="sidebar_bg" value="color_6" id="sidebar_bg_6">
                  <label for="sidebar_bg_6"></label>
                </span>
                <span>
                  <input type="radio" name="sidebar_bg" value="color_7" id="sidebar_bg_7">
                  <label for="sidebar_bg_7"></label>
                </span>
                <span>
                  <input type="radio" name="sidebar_bg" value="color_8" id="sidebar_bg_8">
                  <label for="sidebar_bg_8"></label>
                </span>
			  </li>
		    </ul>
		  </li>
          <!--切换主题配色-->
          <li class="dropdown dropdown-profile">
            <a href="javascript:void(0)" data-toggle="dropdown" class="dropdown-toggle">
                <span class="d-none d-sm-inline">{{Auth::user()->username}}<span class="caret"></span></span>
                <img class="img-avatar img-avatar-36 m-l-10" src="/assets/images/avatar.png" alt="{{Auth::user()->username}}" />
            </a>
            <ul class="dropdown-menu dropdown-menu-right">
                @if(Auth::user()->is_admin)
                <li>
                    <a class="dropdown-item" href="{{url('admin')}}">
                        <i class="mdi mdi-settings fs-16"></i>&nbsp;&nbsp;管理中心
                    </a>
                </li>
                @endif
                <li>
                    <a class="dropdown-item" href="{{url('profile')}}">
                        <i class="mdi mdi-account fs-16"></i>&nbsp;&nbsp;账号中心
                    </a>
                </li>
                <li class="dropdown-divider"></li>
                <li>
                    <a class="dropdown-item text-danger font-weight-bold" href="{{url('logout')}}">
                        <i class="mdi mdi-logout-variant fs-16"></i>&nbsp;&nbsp;退出登录
                    </a>
                </li>
            </ul>
          </li>
        </ul>
        
      </nav>
      
    </header>
    <!--End 头部信息-->
    
    <!--页面主要内容-->
    <main class="lyear-layout-content pl-0">
        @yield('content')
    </main>
    <!--End 页面主要内容-->
    @if(Session::get("admin"))
        <div class="position-fixed" style="right: 10px;bottom:10px;width:270px;">
            <div class="card card-body bg-translucent shadow">
                <p class="font-weight-bold">当前身份：{{Auth::user()->username}}</p>
                <button class="btn btn-sm btn-danger" id="return_to_admin"> 返回管理页面 </button>
            </div>
        </div>
    @endif
  </div>
</div>

<script type="text/javascript" src="/assets/main/js/jquery.min.js"></script>
<script type="text/javascript" src="/assets/main/js/popper.min.js"></script>
<script type="text/javascript" src="/assets/main/js/bootstrap.min.js"></script>
<script type="text/javascript" src="/assets/main/js/perfect-scrollbar.min.js"></script>
<script type="text/javascript" src="/assets/main/js/jquery.cookie.min.js"></script>
<script type="text/javascript" src="/assets/main/js/main.min.js"></script>
<script src="/assets/main/js/jquery-confirm/jquery-confirm.min.js"></script>
<script src="/assets/main/js/bootstrap-notify.min.js"></script>
<script type="text/javascript" src="/assets/main/js/wow.js"></script>
<script type="text/javascript">

    function showsidebar() {
        $(".lyear-aside-toggler").click();
    }
    
    // Elements Animation
    if($('.wow').length){
    	var wow = new WOW(
    	  {
    		boxClass:     'wow',      // animated element css class (default is wow)
    		animateClass: 'animated', // animation css class (default is animated)
    		offset:       0,          // distance to the element when triggering the animation (default is 0)
    		mobile:       false,       // trigger animations on mobile devices (default is true)
    		live:         true       // act on asynchronously loaded content (default is true)
    	  }
    	);
    	wow.init();
    }
    
    // Scroll to a Specific Div
    if($('.scroll-to-target').length){
    	$(".scroll-to-target").on('click', function() {
    		var target = $(this).attr('data-target');
    	   // animate
    	   $('html, body').animate({
    		   scrollTop: $(target).offset().top
    		 }, 1500);
    
    	});
    }
</script>
<script>
$(document).ready(function() {
  var isMenuVisible = false;
  var fabMenu = $(".fab-menu");
  var fab = $(".fab");

  fab.click(function() {
     $(this).toggleClass("mdi-rotate-90");
    if (isMenuVisible) {
      fabMenu.addClass("hide");

      fabMenu.one("animationend", function() {
        fabMenu.removeClass("hide show");
        isMenuVisible = false;
      });
    } else {
      fabMenu.addClass("show");
      isMenuVisible = true;
    }
  });
});
</script>
@yield('script')
@if(Session::get("admin"))
    <script type="text/javascript">
    
        $("#return_to_admin").click(function () {
            $.ajax({
                'url': "{{url("switchToAdmin")}}",
                'data': {
                    '_token': "{{csrf_token()}}"
                },
                'dataType': "json",
                'type': "POST",
                success: function (ret) {
                    if (ret.status == 'success') {
                        $.alert({
                            title: '提示',
                            content: '切换成功',
                            type: 'green',
                            buttons: {
                                confirm: {
                                    text: '确定',
                                    btnClass: 'btn-primary',
                                    action: function() {
                                        window.location.href = "{{url('admin')}}";
                                    }
                                }
                            }
                        });
                    }
                },
                error: function (ret) {
                    $.notify({
                        message: "操作失败：" + ret,
                    },{
                        type: 'danger',
                        allow_dismiss: false,
                        placement: {
                        	from: "top",
                        	align: "center"
                        },
                        delay: 2000,
                    });
                }
            });
        });
    </script>
@endif
</body>
</html>
