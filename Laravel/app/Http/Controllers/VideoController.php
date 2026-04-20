<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;

class VideoController extends Controller
{
    private function transcodeToTs($url, $params)
    {
        $ffmpegPath = 'C:\\ffmpeg\\ffmpeg.exe';
        if (!file_exists($ffmpegPath)) {
            return response('FFmpeg未找到', 500);
        }
        
        $videoFilters = isset($params['videoFilters']) ? '-vf "' . $params['videoFilters'] . '"' : '';
        $filterComplex = isset($params['useFilterComplex']) ? '-filter_complex "' . $params['videoFilters'] . '"' : '';
        
        $logFile = 'C:\\ffmpeg\\ffmpeg_' . date('Ymd-His') . '.log';
        
        $ffmpegCmd = sprintf(
            '"%s" -y -i "%s" %s %s -map %s -map %s -c:v %s -b:v %s -c:a %s -b:a %s -f mpegts -"',
            $ffmpegPath,
            $url,
            $params['useFilterComplex'] ? $filterComplex : $videoFilters,
            $params['useFilterComplex'] ? '' : $videoFilters,
            $params['mapVideo'],
            $params['mapAudio'],
            $params['videoCodec'],
            $params['videoBitrate'],
            $params['audioCodec'],
            $params['audioBitrate']
        );
        
        $filename = 'stream_' . time() . '.ts';
        
        header('Content-Type: video/mp2t');
        header('Content-Disposition: attachment; filename=' . $filename);
        header('Cache-Control: no-cache, no-store, must-revalidate');
        header('Pragma: no-cache');
        header('Expires: 0');
        header('X-Accel-Buffering: no');
        
        passthru($ffmpegCmd, $return_var);
        
        if ($return_var !== 0) {
            return response('FFmpeg转码失败，返回码: ' . $return_var, 500);
        }
        
        exit;
    }
    
    public function jmtvTs(Request $request)
    {
        try {
            // 获取频道ID参数
            $SID = $request->get('id');
            if (!$SID) {
                return response('参数有误', 400);
            }
            
            // 构建视频流URL
            $url = 'http://192.168.199.5:9981/stream/channelid/' . $SID;
            
            // 检查远程流是否可访问
            $context = stream_context_create([
                'http' => [
                    'timeout' => 10 // 10秒超时
                ]
            ]);
            
            $handle = @fopen($url, 'rb', false, $context);
            if (!$handle) {
                return response('无法打开视频流', 500);
            }
            
            // 设置响应头
            $filename = 'jmtv_' . time() . '.ts';
            
            return response()->stream(function() use ($handle) {
                // 循环读取视频流并输出
                while (!feof($handle)) {
                    $chunk = fread($handle, 8192);
                    if ($chunk === false) {
                        break;
                    }
                    echo $chunk;
                    flush();
                    
                    // 检测客户端连接是否已经断开
                    if (connection_aborted()) {
                        break;
                    }
                }
                fclose($handle);
            }, 200, [
                'Content-Type' => 'video/mp2t',
                'Content-Disposition' => 'attachment; filename=' . $filename,
                'Cache-Control' => 'no-cache, no-store, must-revalidate',
                'Pragma' => 'no-cache',
                'Expires' => '0'
            ]);
            
        } catch (\Exception $e) {
            return response('内部服务器错误: ' . $e->getMessage(), 500);
        }
    }

    public function jmtv2Ts(Request $request)
    {
        try {
            $SID = $request->get('id');
            if (!$SID) {
                return response('频道SID参数必需', 400);
            }
            
            $url = 'http://192.168.199.5:9981/stream/channelid/' . $SID;
            
            $ffmpegParams = [
                'videoFilters' => 'yadif=1,scale=iw*sar:ih,scale=ih*16/9:ih,crop=ih*16/9:ih,setsar=1:1',
                'videoCodec' => 'h264_amf',
                'videoBitrate' => '2500k',
                'audioCodec' => 'aac',
                'audioBitrate' => '128k',
                'mapVideo' => '0:v',
                'mapAudio' => '0:a',
                'useFilterComplex' => false
            ];
            
            return $this->transcodeToTs($url, $ffmpegParams);
            
        } catch (\Exception $e) {
            return response('内部服务器错误: ' . $e->getMessage(), 500);
        }
    }
    
    public function hkdvbTs(Request $request)
    {
        try {
            // 获取频道ID参数
            $SID = $request->get('sid');
            if (!$SID) {
                return response('频道SID参数必需', 400);
            }
            
            // 获取端口参数
            $Port = $request->get('DIP');
            if (!$Port) {
                return response('DIP端口参数必需', 400);
            }
            
            // 构建视频流URL
            $url = 'http://192.168.0.3:800' . $Port . '/bysid/' . $SID;
            
            // 检查远程流是否可访问
            $context = stream_context_create([
                'http' => [
                    'timeout' => 10 // 10秒超时
                ]
            ]);
            
            $handle = @fopen($url, 'rb', false, $context);
            if (!$handle) {
                return response('无法打开视频流', 500);
            }
            
            // 设置响应头
            $filename = 'hkdvb_' . time() . '.ts';
            
            return response()->stream(function() use ($handle) {
                // 循环读取视频流并输出
                while (!feof($handle)) {
                    $chunk = fread($handle, 8192);
                    if ($chunk === false) {
                        break;
                    }
                    echo $chunk;
                    flush();
                    
                    // 检测客户端连接是否已经断开
                    if (connection_aborted()) {
                        break;
                    }
                }
                fclose($handle);
            }, 200, [
                'Content-Type' => 'video/mp2t',
                'Content-Disposition' => 'attachment; filename=' . $filename,
                'Cache-Control' => 'no-cache, no-store, must-revalidate',
                'Pragma' => 'no-cache',
                'Expires' => '0'
            ]);
            
        } catch (\Exception $e) {
            return response('内部服务器错误: ' . $e->getMessage(), 500);
        }
    }
    
    public function hkdvb2Ts(Request $request)
    {
        try {
            $SID = $request->get('sid');
            if (!$SID) {
                return response('频道SID参数必需', 400);
            }
            
            $Port = $request->get('DIP');
            if (!$Port) {
                return response('DIP端口参数必需', 400);
            }
            
            $url = 'http://192.168.0.3:800' . $Port . '/bysid/' . $SID;
            
            $specialChannels = [1, 2, 82, 96, 99];
            $soundChannels = [1, 31, 82, 77, 99];
            $audioTrack = in_array($SID, $soundChannels) ? "0:a:1" : "0:a:0";
            
            if (in_array($SID, $specialChannels)) {
                $ffmpegParams = [
                    'videoFilters' => '[0:v]yadif=1[deint];[0:s]scale=1920:1080[sub];[deint][sub]overlay[v]',
                    'videoCodec' => 'h264_amf',
                    'videoBitrate' => '2500k',
                    'audioCodec' => 'aac',
                    'audioBitrate' => '128k',
                    'mapVideo' => '[v]',
                    'mapAudio' => $audioTrack,
                    'useFilterComplex' => true
                ];
            } else {
                $ffmpegParams = [
                    'videoFilters' => 'yadif=1',
                    'videoCodec' => 'h264_amf',
                    'videoBitrate' => '2500k',
                    'audioCodec' => 'aac',
                    'audioBitrate' => '128k',
                    'mapVideo' => '0:v',
                    'mapAudio' => $audioTrack,
                    'useFilterComplex' => false
                ];
            }
            
            return $this->transcodeToTs($url, $ffmpegParams);
            
        } catch (\Exception $e) {
            return response('内部服务器错误: ' . $e->getMessage(), 500);
        }
    }
}