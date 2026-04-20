@extends('user.layouts')
@section('css')
<style>
    /* PlayBox */
    .play-warp {
        zoom:1;
        clear:both;
        margin-top: -2px;
    }
    @media (min-width: 1400px) {
        .play-warp {
            padding: 0 32vh;
        }
    }
    .play-warp .play-bd {
        background-color: #000;
        height: 0;
        padding-bottom: 56.25%; /* 16:9 宽高比 */
        position: relative;
        overflow: hidden;
    }

    /* Line-tab */
    .line-tab {
        background: #f2f2f2;
        margin-bottom: 20px;
        border-bottom: 2px solid #eee;
        padding:10px;
        position:relative;
    }
    
    .playlist {
        width:100%;
    }
    
    /* Player */
    #liveplayer {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
    }
    
</style>
@endsection
@section('content')
    <div class="container-fluid p-t-15">
        <div class="row">
            <div class="col-lg-12">
                <div class="card wow bounceInUp animated" style="animation-duration: 800ms; animation-delay: 0ms;">
                    <header class="card-header d-flex justify-content-between">
                        <div class="card-title">
                            <button type=button class="btn btn-sm btn-outline-success mr-2" onclick="window.location.href='{{url('liveList')}}'">
                                <i class='mdi mdi-arrow-left-bold'></i>
                            </button>
                        </div>
                        <span>{{ $channel->name }}</span>
                        <div class="card-actions">
                            <button type=button class="btn btn-sm btn-outline-success" onclick="reloadPlayer()">刷新</button>
                        </div>
                    </header>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-12">
                                <div class="play-warp mx-auto">
                                    <div class="play-bd">
                                        <video id="liveplayer" controls playsinline></video>
                                    </div>
                                    <div class="line-tab">
                                        <div class="row m-b-5">
                                            <div class="col-12 d-flex align-items-start">
                                                <div class="input-group w-auto">
                                                    <div class="input-group-prepend">
                                                        <div class="input-group-text">切换节目：</div>
                                                    </div>
                                                </div>
                                                <select class="btn btn-default form-control" id="channelList">
                                                    @foreach(array_unique($channels->pluck('name')->toArray()) as $channelName)
                                                        <option value="{{ url('livePlay', ['cate' => request()->route('cate'), 'channel' => $channelName]) }}" {{ request()->route('channel') == $channelName ? 'selected' : '' }}>{{ $channelName }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-12 d-flex align-items-start">
                                                <div class="input-group w-auto">
                                                    <div class="input-group-prepend">
                                                        <div class="input-group-text">更换线路：</div>
                                                    </div>
                                                </div>
                                                <select class="btn btn-default playlist form-control">
                                                    @foreach($playurls as $playurl)
                                                        <option value='{{ $playurl['url'] }}' {{ $loop->first ? 'selected' : '' }}>{{ $playurl['name'] }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="card border-secondary card-shadowed" data-toggle="collapse" data-target="#playing" aria-expanded="true">
                                    <div class="card-header">
                                        <div class="card-title">正在播放</div>
                                    </div>
                                    <div id="playing" class="collapse show">
                                        <div class="card-body">
                                            @if ($playingProgram)
                                                <div class="callout program">{{ $playingProgram['start'] }}-{{ $playingProgram['end'] }}&nbsp;&nbsp;{{ $playingProgram['title'] }}</div>
                                            @else
                                                <div class="callout callout-danger">暂无数据。</div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="card border-secondary card-shadowed" data-toggle="collapse" data-target="#list" aria-expanded="true">
                                    <div class="card-header">
                                        <div class="card-title">节目列表</div>
                                    </div>
                                    <div id="list" class="collapse">
                                        <div class="card-body">
                                            @if (count($allPrograms) > 0)
                                                @foreach ($allPrograms as $program)
                                                    <div class="callout program">{{ $program['start'] }}-{{ $program['end'] }}&nbsp;&nbsp;{{ $program['title'] }}</div>
                                                @endforeach
                                            @else
                                                <div class="callout callout-danger">暂无数据。</div>
                                            @endif
                                        </div>
                                    </div>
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
    <script src="https://cdn.jsdelivr.net/npm/mpegts.js@1.6.2/dist/mpegts.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/hls.js@latest"></script>
    <script>
        // 浏览器检测和提示
        function showBrowserWarning() {
            const userAgent = navigator.userAgent.toLowerCase();
            const isEdge = userAgent.includes('windows') && userAgent.includes('edg');
            const isDesktopChrome = (userAgent.includes('windows') || 
                                     userAgent.includes('macintosh') || 
                                     userAgent.includes('linux')) && 
                                    !userAgent.includes('android') && 
                                    userAgent.includes('chrome');
            
            if (isEdge) {
                $('.col-lg-12').prepend('<div class="alert alert-info text-center">检测到你在使用EDGE浏览器，请先安装<a href="https://microsoftedge.microsoft.com/addons/search/CORSUnblock" class="alert-link" target="_blank">CORS解锁插件</a></div>');
            } else if (isDesktopChrome) {
                $('.col-lg-12').prepend('<div class="alert alert-info text-center">检测到你在使用Chrome浏览器，请先安装<a href="https://chromewebstore.google.com/search/CORS-Unblock" class="alert-link" target="_blank">CORS解锁插件</a></div>');
            }
        }

        // 播放器管理器
        const PlayerManager = {
            hls: null,
            flvPlayer: null,
            videoElement: document.getElementById('liveplayer'),
            
            // 初始化播放器
            init(url) {
                this.destroyCurrentPlayers();
                this.tryPlayer(url);
            },
            
            // 销毁现有播放器
            destroyCurrentPlayers() {
                if (this.hls) {
                    this.hls.destroy();
                    this.hls = null;
                }
                if (this.flvPlayer) {
                    this.flvPlayer.destroy();
                    this.flvPlayer = null;
                }
                this.videoElement.src = '';
            },
            
            // 先尝试HLS，失败后尝试FLV
            tryPlayer(url) {
                this.tryFlv(url).catch(() => {
                    this.destroyCurrentPlayers();
                    this.tryHls(url).catch(() => {
                        this.destroyCurrentPlayers();
                        this.fallbackToNativeVideo(url);
                    });
                });
            },
            
            // 尝试HLS播放
            tryHls(url) {
                return new Promise((resolve, reject) => {
                    if (Hls.isSupported()) {
                        this.hls = new Hls();
                        this.hls.loadSource(url);
                        this.hls.attachMedia(this.videoElement);
                        
                        this.hls.on(Hls.Events.MANIFEST_PARSED, () => {
                            this.attemptAutoplay();
                            resolve();
                        });
                        
                        this.hls.on(Hls.Events.ERROR, (event, data) => {
                            if (data.fatal) {
                                console.error('HLS播放错误');
                                reject();
                            }
                        });
                    } else if (this.videoElement.canPlayType('application/vnd.apple.mpegurl')) {
                        // 原生HLS支持(Safari)
                        this.videoElement.src = url;
                        this.videoElement.addEventListener('loadedmetadata', () => {
                            this.attemptAutoplay();
                            resolve();
                        });
                    } else {
                        reject();
                    }
                });
            },
            
            // 尝试FLV/TS播放
            tryFlv(url) {
                return new Promise((resolve, reject) => {
                    if (mpegts.isSupported()) {
                        this.flvPlayer = mpegts.createPlayer({
                            type: 'mse',
                            isLive: true,
                            url: url
                        });
                        
                        this.flvPlayer.attachMediaElement(this.videoElement);
                        this.flvPlayer.load();
                        
                        this.videoElement.addEventListener('canplay', () => {
                            this.attemptAutoplay();
                            resolve();
                        });
                        
                        this.flvPlayer.on('error', () => {
                            console.error('FLV/TS播放错误');
                            reject();
                        });
                    } else {
                        reject();
                    }
                });
            },
            
            // 回退到原生video标签
            fallbackToNativeVideo(url) {
                this.videoElement.src = url;
            },
            
            // 尝试自动播放
            attemptAutoplay() {
                this.videoElement.play().catch(e => {
                    console.error('Autoplay failed:', e);
                });
            }
        };

        // 显示通知
        function showNotify(message, type) {
            $.notify({
                message: message,
            },{
                type: type,
                allow_dismiss: false,
                placement: {
                    from: "top",
                    align: "center"
                },
                delay: 2000,
            });
        }
        
        // 刷新
        function reloadPlayer() {
            const currentUrl = $('.playlist option:selected').val();
            PlayerManager.init(currentUrl);
        }
        
        // 初始化页面
        $(document).ready(function() {
            //showBrowserWarning();
            
            // 初始化播放器
            const initialUrl = $('.playlist option:selected').val();
            PlayerManager.init(initialUrl);
            
            // 频道切换
            $("#channelList").change(function() {
                window.location.href = $(this).val();
            });
            
            // 线路切换
            $(".playlist").change(function() {
                const newUrl = $(this).val();
                PlayerManager.init(newUrl);
            });
            
            // 随机颜色类
            const colorClasses = ['primary', 'success', 'danger', 'warning', 'info'];
            $('.program').each(function() {
                const randomIndex = Math.floor(Math.random() * colorClasses.length);
                $(this).addClass('callout-' + colorClasses[randomIndex]);
            });
        });
    </script>
@endsection