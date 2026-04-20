@extends('admin.layouts')
@section('css')
@endsection
@section('content')
    <div class="container-fluid p-t-15">
        <div class="row">
            <div class="col-sm-6 col-lg-3">
                <div class="card bg-info">
                    <div class="card-body clearfix" onclick="skip('admin/userList');">
                        <div class="flex-box">
                            <span class="img-avatar img-avatar-48 bg-translucent"><i class="mdi mdi-account-multiple fs-22"></i></span>
                            <span class="fs-22 lh-22">{{$totalUserCount}}</span>
                        </div>
                        <div class="text-right">总用户</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script type="text/javascript">
        function skip(url) {
            window.location.href = url;
        }
    </script>
@endsection
