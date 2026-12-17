<?php
namespace App\Models;
use PDO;
class Database{
 private static $pdo=null;
 public static function pdo(){
  if(self::$pdo) return self::$pdo;
  $driver=envv("DB_DRIVER","mysql");
  if($driver==="sqlite"){ $path=envv("DB_SQLITE_PATH","storage/database.sqlite"); if(!str_starts_with($path,"/")) $path=base_path($path); @mkdir(dirname($path),0775,true); self::$pdo=new PDO("sqlite:".$path); self::$pdo->exec("PRAGMA foreign_keys=ON"); }
  else { $dsn="mysql:host=".envv("DB_HOST","localhost").";port=".envv("DB_PORT","3306").";dbname=".envv("DB_NAME","").";charset=utf8mb4"; self::$pdo=new PDO($dsn,envv("DB_USER",""),envv("DB_PASS","")); }
  self::$pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
  self::$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC);
  return self::$pdo;
 }
 public static function driver(){ return envv("DB_DRIVER","mysql"); }
}
