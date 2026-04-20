<!DOCTYPE html>
<!--[if IE 8]> <html lang="{{app()->getLocale()}}" class="ie8 no-js"> <![endif]-->
<!--[if IE 9]> <html lang="{{app()->getLocale()}}" class="ie9 no-js"> <![endif]-->
<!--[if !IE]><!-->
<html lang="{{app()->getLocale()}}">
<!--<![endif]-->
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1" />
@yield('meta')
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
<!--页面loading end-->
<div class="lyear-layout-web">
  <div class="lyear-layout-container">
    <!--左侧导航-->
    <aside class="lyear-layout-sidebar">
       
      <!-- logo -->
      <div id="logo" class="sidebar-header">
        <a href="{{url('/')}}"><img src="/assets/images/logo-sidebar.png" title="{{\App\Components\Helpers::systemConfig()['website_name']}}" alt="{{\App\Components\Helpers::systemConfig()['website_name']}}" /></a>
      </div>
      <div class="lyear-layout-sidebar-info lyear-scroll"> 
        
        <nav class="sidebar-main">
          <ul class="nav-drawer">
            <li class="{{in_array(Request::path(), ['admin']) ? 'active open' : ''}}">
              <a href="{{url('admin')}}"><i class="mdi mdi-home"></i><span>管理中心</span></a>
            </li>
            <li class="{{in_array(Request::path(), ['admin/inviteList']) ? 'active open' : ''}}">
              <a href="{{url('admin/inviteList')}}"><i class="mdi mdi-teach"></i><span>邀请管理</span></a>
            </li>
            <li class="{{in_array(Request::path(), ['admin/contactList', 'admin/contactReply']) ? 'active open' : ''}}">
                <a href="{{url('admin/contactList')}}"><i class="mdi mdi-comment-text-multiple-outline"></i><span>客服管理</span></a>
            </li>
            <li class="{{in_array(Request::path(), ['admin/articleList', 'admin/addArticle', 'admin/editArticle']) ? 'active open' : ''}}">
                <a href="{{url('admin/articleList')}}"><i class="mdi mdi-file-document-box-multiple"></i><span>文章管理</span></a>
            </li>
            <li class="nav-item nav-item-has-subnav {{in_array(Request::path(), ['admin/sitesList', 'admin/addSite', 'admin/editSite', 'admin/parsesList', 'admin/addParse', 'admin/editParse']) ? 'active open' : ''}}">
                <a href="javascript:void(0)"><i class="mdi mdi-television-box"></i><span>点播管理</span></a>
                <ul class="nav nav-subnav">
                    <li class="{{in_array(Request::path(), ['admin/sitesList', 'admin/addSite', 'admin/editSite']) ? 'active open' : ''}}">
                        <a href="{{url('admin/sitesList')}}">站点管理</a>
                    </li>
                    <li class="{{in_array(Request::path(), ['admin/parsesList', 'admin/addParse', 'admin/editParse']) ? 'active open' : ''}}">
                        <a href="{{url('admin/parsesList')}}">解析管理</a>
                    </li>
                </ul>
            </li>
            <li class="nav-item nav-item-has-subnav {{in_array(Request::path(), ['admin/ChannelList']) ? 'active open' : ''}}">
                <a href="javascript:void(0)"><i class="mdi mdi-television-box"></i><span>直播管理</span></a>
                <ul class="nav nav-subnav">
                    <li class="{{in_array(Request::input('type'), ['default']) ? 'active open' : ''}}">
                        <a href="{{url('admin/ChannelList?type=default')}}">默认频道</a>
                    </li>
                    <li class="{{in_array(Request::input('type'), ['web']) ? 'active open' : ''}}">
                        <a href="{{url('admin/ChannelList?type=web')}}">网页频道</a>
                    </li>
                </ul>
            </li>
            <li class="nav-item nav-item-has-subnav {{in_array(Request::path(), ['admin/userList', 'admin/devicesList', 'admin/addUser', 'admin/editUser', 'admin/userBanLogList']) ? 'active open' : ''}}">
                <a href="javascript:void(0)"><i class="mdi mdi-account-multiple"></i><span>用户管理</span></a>
                <ul class="nav nav-subnav">
                    <li class="{{in_array(Request::path(), ['admin/userList', 'admin/addUser', 'admin/editUser', 'admin/export', 'admin/userMonitor']) ? 'active open' : ''}}">
                        <a href="{{url('admin/userList')}}">用户列表</a>
                    </li>
                    <li class="{{in_array(Request::path(), ['admin/devicesList']) ? 'active open' : ''}}">
                        <a href="{{url('admin/devicesList')}}">用户设备列表</a>
                    </li>
                    <li class="{{in_array(Request::path(), ['admin/userBanLogList']) ? 'active open' : ''}}">
                        <a href="{{url('admin/userBanLogList')}}">用户封禁记录</a>
                    </li>
                </ul>
            </li>
            <li class="nav-item nav-item-has-subnav {{in_array(Request::path(), ['admin/emailList', 'admin/emailLog']) ? 'active open' : ''}}">
                <a href="javascript:void(0)"><i class="mdi mdi-wrench"></i><span>工具箱</span></a>
                <ul class="nav nav-subnav">
                    <li class="{{in_array(Request::path(), ['admin/emailLog']) ? 'active open' : ''}}">
                        <a href="{{url('admin/emailLog')}}">邮件投递记录</a>
                    </li>
                    <li class="{{in_array(Request::path(), ['logs']) ? 'active open' : ''}}">
                        <a href="{{url('logs')}}" target="_blank">系统运行日志</a>
                    </li>
                </ul>
            </li>
            <li class="nav-item nav-item-has-subnav {{in_array(Request::path(), ['admin/system']) ? 'active open' : ''}}">
                <a href="javascript:void(0)"><i class="mdi mdi-settings"></i><span>设置</span></a>
                <ul class="nav nav-subnav">
                    <li class="{{in_array(Request::path(), ['admin/system']) ? 'active open' : ''}}">
                        <a href="{{url('admin/system')}}">系统设置</a>
                    </li>
                </ul>
            </li>
          </ul>
        </nav>
        
        <div class="sidebar-footer">
          <p class="copyright">&copy; 2020-{{date("Y")}}</p>
          <p class="copyright">&copy; <a href="{{url('/')}}">{{\App\Components\Helpers::systemConfig()['website_name']}}</a>. 版权所有.</p>
        </div>
      </div>
      
    </aside>
    <!--End 左侧导航-->
    
    <!--头部信息-->
    <header class="lyear-layout-header">
      
      <nav class="navbar">
      
        <div class="navbar-left">
          <div class="lyear-aside-toggler">
            <span class="lyear-toggler-bar"></span>
            <span class="lyear-toggler-bar"></span>
            <span class="lyear-toggler-bar"></span>
          </div>
        </div>
        
        <ul class="navbar-right d-flex align-items-center">
          <!--切换主题配色-->
		  <li class="dropdown dropdown-skin">
		    <span data-toggle="dropdown" class="icon-item"><i class="mdi mdi-palette"></i></span>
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
                <span>{{Auth::user()->username}}<span class="caret"></span></span>
                <img class="img-avatar img-avatar-36 m-l-10" src="/assets/images/avatar.png" alt="{{Auth::user()->username}}" />
            </a>
            <ul class="dropdown-menu dropdown-menu-right">
                <li>
                    <a class="dropdown-item" href="{{url('/user')}}">
                        <i class="mdi mdi-account fs-16"></i>&nbsp;&nbsp;个人中心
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
    <main class="lyear-layout-content">
        @yield('content')
    </main>
    <!--End 页面主要内容-->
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
@yield('script')
</body>
</html>
