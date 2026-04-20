@extends('admin.layouts')
@section('css')
@endsection
@section('content')
    <div class="container-fluid p-t-15">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">{{$info->title}}</div>
                        <div class="card-actions">
                            <a href="/admin/articleList">
                                <button class="btn btn-sm btn-outline-info"><i class="mdi mdi-chevron-left-circle"></i> 返回</button>
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        {!! $info->content !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
@endsection
