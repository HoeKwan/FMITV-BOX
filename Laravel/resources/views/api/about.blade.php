<!DOCTYPE html>
<!--[if IE 8]> <html lang="{{app()->getLocale()}}" class="ie8 no-js"> <![endif]-->
<!--[if IE 9]> <html lang="{{app()->getLocale()}}" class="ie9 no-js"> <![endif]-->
<!--[if !IE]><!-->
<html lang="{{app()->getLocale()}}">
<!--<![endif]-->
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>{{\App\Components\Helpers::systemConfig()['website_name']}}</title>
<link rel="shortcut icon" href="{{asset('favicon.ico')}}" />
<meta name="renderer" content="webkit" />

<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-touch-fullscreen" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="default">
<link rel="stylesheet" type="text/css" href="/assets/main/css/materialdesignicons.min.css">
<link rel="stylesheet" type="text/css" href="/assets/main/css/bootstrap.min.css">
<link rel="stylesheet" type="text/css" href="/assets/main/css/style.min.css">
</head>
  
<body>
    <main class="container-fluid m-t-15">
        <div class="">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="card-title">更新日志</div>
                        </div>
                        <div class="card-body">
                            {!! $info !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    
    <script type="text/javascript" src="/assets/main/js/jquery.min.js"></script>
    <script type="text/javascript" src="/assets/main/js/bootstrap.min.js"></script>
    <script type="text/javascript" src="/assets/main/js/main.min.js"></script>
</body>
</html>
