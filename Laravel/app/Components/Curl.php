<?php

namespace App\Components;

class Curl
{
    /**
     * @param string $url  请求地址
     * @param array  $data 数据，如果有数据则用POST请求
     *
     * @return mixed
     */
    public static function send($url, $data = [])
    {
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_TIMEOUT, 10);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($curl, CURLOPT_URL, $url);

        if ($data) {
            curl_setopt($curl, CURLOPT_POST, 1);
            curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
        }

        if (isset($_SERVER)) {
            if (isset($_SERVER['HTTP_CF_CONNECTING_IP'])) {
                $_SERVER['REMOTE_ADDR'] = $_SERVER['HTTP_CF_CONNECTING_IP'];
                $ip = $_SERVER['REMOTE_ADDR'];
            } elseif (isset($_SERVER['HTTP_X_FORWARDED_FOR'])) {
                $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
            } elseif (isset($_SERVER['HTTP_CLIENT_IP'])) {
                $ip = $_SERVER['HTTP_CLIENT_IP'];
            } elseif (isset($_SERVER['REMOTE_ADDR'])) {
                $ip = $_SERVER['REMOTE_ADDR'];
            } else {
                $ip = '';
            }
        } else {
            // 绕过CDN获取真实访客IP
            if (getenv('HTTP_X_FORWARDED_FOR')) {
                $ip = getenv('HTTP_X_FORWARDED_FOR');
            } elseif (getenv('HTTP_CLIENT_IP')) {
                $ip = getenv('HTTP_CLIENT_IP');
            } else {
                $ip = getenv('REMOTE_ADDR');
            }
        }
        
        // 添加访客 IP 地址到请求头
        if (!is_null($ip)) {
            curl_setopt($curl, CURLOPT_HTTPHEADER, ['CLIENT-IP: ' . $ip]);
            curl_setopt($curl, CURLOPT_HTTPHEADER, ['X-REAL-IP: ' . $ip]);
            curl_setopt($curl, CURLOPT_HTTPHEADER, ['X-Forwarded-For: ' . $ip]);
        }
        
        $res = curl_exec($curl);
        curl_close($curl);

        return $res;
    }
}