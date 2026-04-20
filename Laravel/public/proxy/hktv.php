<?php

if (isset($_GET['sid']) && isset($_GET['vid'])){

	$SID = $_GET['sid'];
	$VID = $_GET['vid'];
	
	$curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, 'http://192.168.0.254:8080/live/' . $SID . '-' . $VID . '.ts');
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_TIMEOUT, 25);
    $playts = curl_exec($curl);
    curl_close($curl);
    header("Content-Type: video/mp2t");
    header("Content-Disposition: attachment;filename=hktv_" . time() . '.ts');
    print_r($playts);
    
} else {
	
	header('Access-Control-Allow-Credentials: true');
	header('Access-Control-Allow-Origin: *');
	header("Content-type: application/vnd.apple.mpegurl");
	
	$VID = $_GET['vid'];
	
	$curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, 'http://192.168.0.254:8080/live/' . $VID . '.m3u8');
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    $m3u8 = curl_exec($curl);
    curl_close($curl);
    
	$out = preg_replace('/' . preg_quote($VID) . '-(\d+)\.ts/', 'http://' . $_SERVER['HTTP_HOST'] . '/hktv.ts?sid=' . $VID . '&vid=$1', $m3u8);

	echo $out;
	
}

?>