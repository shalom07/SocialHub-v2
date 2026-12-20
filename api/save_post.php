<?php
require "bootstrap.php";csrf();require "db.php";if($_SERVER["REQUEST_METHOD"]!=="POST")out(["success"=>false,"message"=>"POST required."],405);
$d=input();$id=filter_var($d["id"]??null,FILTER_VALIDATE_INT);$title=trim((string)($d["title"]??""));$caption=trim((string)($d["caption"]??""));$p=$d["platforms"]??[];$status=$d["status"]??"draft";$date=trim((string)($d["scheduled_at"]??""));
if($title===""||mb_strlen($title)>255||$caption==="")out(["success"=>false,"message"=>"Enter a title (max 255 characters) and caption."],400);
if(!is_array($p)||!platformsOk($p))out(["success"=>false,"message"=>"Choose valid social platforms."],400);
if(!in_array($status,["draft","scheduled"],true))out(["success"=>false,"message"=>"Invalid status."],400);
if($status==="scheduled"&&$date==="")out(["success"=>false,"message"=>"Scheduled posts need a date and time."],400);
if($date!==""){$dt=DateTime::createFromFormat("Y-m-d H:i:s",$date)?:DateTime::createFromFormat("Y-m-d H:i",$date);if(!$dt)out(["success"=>false,"message"=>"Invalid date/time."],400);$date=$dt->format("Y-m-d H:i:s");}else $date=null;
try{if($id){$s=$pdo->prepare("UPDATE posts SET title=?,caption=?,platforms=?,scheduled_at=?,status=? WHERE id=?");$s->execute([$title,$caption,json_encode(array_values($p)),$date,$status,$id]);$check=$pdo->prepare("SELECT id FROM posts WHERE id=?");$check->execute([$id]);if(!$check->fetch())out(["success"=>false,"message"=>"Post not found."],404);out(["success"=>true,"message"=>"Post updated.","post_id"=>$id]);}
$s=$pdo->prepare("INSERT INTO posts(title,caption,platforms,scheduled_at,status) VALUES(?,?,?,?,?)");$s->execute([$title,$caption,json_encode(array_values($p)),$date,$status]);out(["success"=>true,"message"=>"Post saved.","post_id"=>(int)$pdo->lastInsertId()]);}catch(PDOException $e){out(["success"=>false,"message"=>"Database could not save the post."],500);}
