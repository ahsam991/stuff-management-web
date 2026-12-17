<?php
namespace App\Models;
class Model{
 public static function tableColumns($table){ $s=require base_path("config/schema.php"); return array_keys($s[$table]??[]); }
 public static function find($table,$id){ $st=Database::pdo()->prepare("SELECT * FROM `$table` WHERE id=? AND deleted_at IS NULL"); $st->execute([$id]); $r=$st->fetch(); return $r?:null; }
 public static function insert($table,$data){ $cols=self::tableColumns($table); $data=array_intersect_key($data,array_flip($cols)); $data["created_at"]=$data["created_at"]??now_sql(); $data["updated_at"]=now_sql(); $keys=array_keys($data); $sql="INSERT INTO `$table` (`".implode("`,`",$keys)."`) VALUES (".implode(",",array_fill(0,count($keys),"?")).")"; Database::pdo()->prepare($sql)->execute(array_values($data)); return (int)Database::pdo()->lastInsertId(); }
 public static function update($table,$id,$data){ $cols=self::tableColumns($table); $data=array_intersect_key($data,array_flip($cols)); unset($data["id"]); $data["updated_at"]=now_sql(); $sets=[]; foreach(array_keys($data) as $k) $sets[]="`$k`=?"; Database::pdo()->prepare("UPDATE `$table` SET ".implode(",",$sets)." WHERE id=?")->execute([...array_values($data),$id]); }
 public static function softDelete($table,$id){ Database::pdo()->prepare("UPDATE `$table` SET deleted_at=?,updated_at=? WHERE id=?")->execute([now_sql(),now_sql(),$id]); }
 public static function query($sql,$params=[]){ $st=Database::pdo()->prepare($sql); $st->execute($params); return $st->fetchAll(); }
 public static function one($sql,$params=[]){ $r=self::query($sql,$params); return $r[0]??null; }
 public static function scalar($sql,$params=[]){ $st=Database::pdo()->prepare($sql); $st->execute($params); return $st->fetchColumn(); }
}
