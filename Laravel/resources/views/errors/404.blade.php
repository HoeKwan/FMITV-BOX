<!DOCTYPE html>
<!--[if IE 8]> <html lang="{{app()->getLocale()}}" class="ie8 no-js"> <![endif]-->
<!--[if IE 9]> <html lang="{{app()->getLocale()}}" class="ie9 no-js"> <![endif]-->
<!--[if !IE]><!-->
<html lang="{{app()->getLocale()}}">
<!--<![endif]-->
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" />
<title>该页面不存在</title>
<link rel="shortcut icon" href="{{asset('favicon.ico')}}" /> </head>
<meta name="author" content="yinqi">
<link href="/assets/main/css/bootstrap.min.css" rel="stylesheet">
<link href="/assets/main/css/materialdesignicons.min.css" rel="stylesheet">
<link href="/assets/main/css/style.min.css" rel="stylesheet">
<style>
body{
    background-color: #fff;
}
.error-page {
    height: 100%;
    position: fixed;
    width: 100%;
}
.error-body {
    padding-top: 5%;
}
.error-body h1 {
    font-size: 210px;
    font-weight: 700;
    text-shadow: 4px 4px 0 #f5f6fa, 6px 6px 0 #33cabb;
    line-height: 210px;
    color: #33cabb;
}
.error-body h4 {
    margin: 30px 0px;
}
</style>
</head>
  
<body>
<section class="error-page">
  <div class="error-box">
    <div class="error-body text-center">
      <h1>404</h1>
      <h4>抱歉，该页面不存在</h4>
      <a href="/" class="btn btn-primary ">返回首页</a>
    </div>
  </div>
</section>
<script type="text/javascript" src="/assets/main/js/jquery.min.js"></script>
<script type="text/javascript" src="/assets/main/js/bootstrap.min.js"></script>
</body>
</html>