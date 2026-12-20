<?php
declare(strict_types=1);session_start();header("Content-Type: application/json; charset=utf-8");
function out(array $data,int $code=200):never{http_response_code($code);echo json_encode($data,JSON_UNESCAPED_UNICODE);exit;}
function csrf():void{$a=$_SERVER["HTTP_X_CSRF_TOKEN"]??"";$b=$_SESSION["csrf"]??"";if(!$a||!$b||!hash_equals($b,$a))out(["success"=>false,"message"=>"Security token invalid. Refresh the page."],403);}
function input():array{$d=json_decode(file_get_contents("php://input")?: "{}",true);if(!is_array($d))out(["success"=>false,"message"=>"Invalid JSON."],400);return $d;}
function platformsOk(array $p):bool{$allowed=["Instagram","TikTok","Facebook"];return count($p)>0&&count(array_unique($p))===count($p)&&!array_diff($p,$allowed);}
