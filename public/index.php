<?php
require dirname(__DIR__)."/app/bootstrap.php";
$path=trim(parse_url($_SERVER["REQUEST_URI"]??"/",PHP_URL_PATH),"/");
// Support running in a sub-folder: strip script directory prefix if present.
$scriptDir=trim(str_replace("\\","/",dirname($_SERVER["SCRIPT_NAME"]??"")),"/");
if($scriptDir!==""&&str_starts_with($path,$scriptDir)) $path=trim(substr($path,strlen($scriptDir)),"/");
if(str_starts_with($path,"public/")) $path=substr($path,7);
$method=$_SERVER["REQUEST_METHOD"]??"GET";
$routes=require base_path("routes/web.php");
foreach($routes as [$m,$pattern,$controller,$action]){
 if($m!==$method) continue;
 $regex="#^".preg_replace(["#\{id\}#","#\{slug\}#"],["(?P<id>[0-9]+)","(?P<slug>[a-z0-9\-]+)"],$pattern)."$#";
 if(preg_match($regex,$path,$matches)){
  $class="App\\Controllers\\".$controller; $obj=new $class();
  $args=[]; if(isset($matches["slug"])) $args[]=$matches["slug"]; if(isset($matches["id"])) $args[]=(int)$matches["id"];
  $obj->$action(...$args); exit;
 }
}
abort(404,"Page not found.");
