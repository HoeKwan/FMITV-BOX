@extends('user.layouts')
@section('css')
<style>
    .list-group {
        max-height: 68vh; /* 设置list-group的最大高度，根据实际需求调整 */
        overflow-y: auto; /* 添加垂直滚动条，当内容超过最大高度时启用滚动 */
    }
    @media (min-height: 950px) {
        .list-group {
            max-height: 74vh;
        }
    }
</style>
@endsection
@section('content')
    <div class="container-fluid p-t-15">
        <div class="row">
            <div class="col-lg-12">
                <div class="card wow bounceInUp animated" style="animation-duration: 800ms; animation-delay: 0ms;">
                    <header class="card-header">
                        <div class="card-title">直播列表</div>
                    </header>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-4 col-md-2 col-xl-1 d-flex flex-column overflow-auto">
                                <label class="text-center badge badge-light pt-3 pb-3">分类列表</label>
                                <div class="nav nav-pills flex-column" aria-orientation="vertical">
                                    @foreach($category as $key => $cate)
                                        <a class="nav-link text-center flex-fill border border-secondary rounded mb-2 {{ $key == 0 ? 'active' : '' }}" data-toggle="pill" href="#cate{{$cate->id}}" aria-selected="{{ $key == 0 ? 'true' : 'false' }}">{{$cate->name}}</a>
                                    @endforeach
                                </div>
                            </div>
                            <div class="col-8 col-md-10 col-xl-11 overflow-auto">
                                <div class="tab-content p-0">
                                    <label class="text-center badge badge-light pt-3 pb-3 w-100">节目列表</label>
                                    @foreach($category as $key => $cate)
                                        <div class="tab-pane fade {{ $key == 0 ? 'show active' : '' }}" id="cate{{$cate->id}}">
                                            <div class="list-group">
                                                @php $uniqueChannels = collect(); @endphp
                                                @foreach($channels->where('category', $cate->name) as $channel)
                                                    @unless($uniqueChannels->contains($channel->name))
                                                        <a href="{{ url('livePlay', ['cate' => $cate->name, 'channel' => $channel->name]) }}" class="list-group-item list-group-item-action">
                                                            <img class="mr-3"  style="max-width: 36px;" src="{{strtr(\App\Components\Helpers::systemConfig()['live_logo_url'], ['{name}' => $channel->name])}}" onerror="this.style.display='none'" />
                                                            <span>{{$channel->name}}</span>
                                                        </a>
                                                        @php $uniqueChannels->push($channel->name); @endphp
                                                    @endunless
                                                @endforeach
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
@endsection