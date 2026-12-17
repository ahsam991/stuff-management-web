<?php
namespace App\Controllers;
class BaseController{
 protected function view($view,$data=[]){ extract($data); $user=\App\Services\AuthService::user(); $modules=require base_path("config/modules.php");
  ob_start(); require base_path("resources/views/".$view.".php"); $content=ob_get_clean();
  if(empty($title)) $title=isset($mod)?$mod["label"]:"Dashboard";
  require base_path("resources/views/layout.php"); }
 protected function plain($view,$data=[]){ extract($data); require base_path("resources/views/".$view.".php"); }
}
