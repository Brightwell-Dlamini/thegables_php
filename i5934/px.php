<?php
$t=isset($_GET['t'])?$_GET['t']:'-';
$f=dirname(__FILE__).'/hits.log';
$ip=isset($_SERVER['REMOTE_ADDR'])?$_SERVER['REMOTE_ADDR']:'-';
$xff=isset($_SERVER['HTTP_X_FORWARDED_FOR'])?$_SERVER['HTTP_X_FORWARDED_FOR']:'-';
$ua=isset($_SERVER['HTTP_USER_AGENT'])?$_SERVER['HTTP_USER_AGENT']:'-';
$uri=isset($_SERVER['REQUEST_URI'])?$_SERVER['REQUEST_URI']:'-';
$ref=isset($_SERVER['HTTP_REFERER'])?$_SERVER['HTTP_REFERER']:'-';
$line=date('c')." PX t=$t ip=$ip xff=$xff ua=$ua uri=$uri ref=$ref\n";
@file_put_contents($f,$line,FILE_APPEND);
header('Content-Type: image/gif');
echo base64_decode('R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7');
