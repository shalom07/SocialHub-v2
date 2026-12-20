<?php
require "bootstrap.php";require "db.php";
try{$rows=$pdo->query("SELECT id,title,caption,platforms,scheduled_at,status,created_at,updated_at FROM posts ORDER BY COALESCE(scheduled_at,created_at) DESC,id DESC")->fetchAll();foreach($rows as &$p){$p["id"]=(int)$p["id"];$p["platforms"]=json_decode($p["platforms"],true)?:[];}unset($p);out(["success"=>true,"posts"=>$rows]);}catch(PDOException $e){out(["success"=>false,"message"=>"Unable to load posts."],500);}
