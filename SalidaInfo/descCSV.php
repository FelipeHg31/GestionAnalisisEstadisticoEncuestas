<?
error_reporting(0);
$url = $_GET["url"];
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="'. $url .'"');