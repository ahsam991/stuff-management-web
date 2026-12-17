<?php
namespace App\Services;
use App\Models\Model;
class AuthService{
 public static function user(){ if(empty($_SESSION["user_id"])) return null; static $u=null; if($u!==null) return $u; try{ $u=Model::find("users",(int)$_SESSION["user_id"]); }catch(\Throwable $e){ $u=null; } if($u&&($u["status"]??"active")!=="active"){ unset($_SESSION["user_id"]); $u=null; } return $u; }
 public static function roles($userId){ try{ return array_column(Model::query("SELECT r.slug FROM roles r JOIN user_roles ur ON ur.role_id=r.id WHERE ur.user_id=? AND r.deleted_at IS NULL",[$userId]),"slug"); }catch(\Throwable $e){ return []; } }
 public static function permissions($userId){ try{ return array_column(Model::query("SELECT DISTINCT p.slug FROM permissions p JOIN role_permissions rp ON rp.permission_id=p.id JOIN user_roles ur ON ur.role_id=rp.role_id WHERE ur.user_id=?",[$userId]),"slug"); }catch(\Throwable $e){ return []; } }
 public static function isSuper($user){ return $user && in_array("platform-super-admin",self::roles($user["id"]),true); }
 public static function isOrgAdmin($user){ if(!$user) return false; $r=self::roles($user["id"]); return (bool)array_intersect($r,["platform-super-admin","organisation-owner","organisation-admin"]); }
 public static function isEmployeeOnly($user=null){ $u=$user?:self::user(); if(!$u) return false; $r=self::roles($u["id"]); return in_array("employee",$r,true)&&count($r)===1; }
 public static function employeeAllowedSlugs(){ return ["employees","attendance","break-requests","attendance-adjustments","shifts","shift-assignments","shift-swaps","availability","leave-balances","leave-requests","leave-types","documents","announcements","messages","tasks","expenses","payslips","policies","training-courses"]; }
 public static function can($perm){ $u=self::user(); if(!$u) return false; if(self::isSuper($u)) return true; return in_array($perm,self::permissions($u["id"]),true); }
 public static function companyAccess($user){ if(self::isOrgAdmin($user)) return null; $rows=Model::query("SELECT company_id FROM user_company_access WHERE user_id=? AND deleted_at IS NULL",[$user["id"]]); return array_map("intval",array_column($rows,"company_id")); }
 public static function branchAccess($user){ if(self::isOrgAdmin($user)) return null; $rows=Model::query("SELECT branch_id FROM user_branch_access WHERE user_id=? AND deleted_at IS NULL",[$user["id"]]); return array_map("intval",array_column($rows,"branch_id")); }
 public static function audit($action,$entity,$id,$desc=""){ $u=self::user(); try{ Model::insert("activity_logs",["organisation_id"=>$u["organisation_id"]??null,"user_id"=>$u["id"]??null,"action"=>$action,"entity_type"=>$entity,"entity_id"=>$id,"description"=>$desc,"ip_address"=>$_SERVER["REMOTE_ADDR"]??null,"user_agent"=>substr($_SERVER["HTTP_USER_AGENT"]??"",0,255)]); }catch(\Throwable $e){} }
 public static function notify($userId,$orgId,$title,$body="",$link=null,$type="info"){ if(!$userId) return; try{ Model::insert("notifications",["organisation_id"=>$orgId,"user_id"=>$userId,"type"=>$type,"title"=>$title,"body"=>$body,"link"=>$link,"is_read"=>0]); }catch(\Throwable $e){} }
 // Can this user access a tenant record? Server-side isolation check used everywhere.
 public static function canAccessRecord($row,$table=null){
  $u=self::user(); if(!$u||!$row) return false;
  if(self::isSuper($u)) return true;
  if(isset($row["organisation_id"])&&$row["organisation_id"]!==null&&(int)$row["organisation_id"]!==(int)$u["organisation_id"]) return false;
  if($table==="organisations"&&(int)$row["id"]!==(int)$u["organisation_id"]) return false;
  $ca=self::companyAccess($u);
  if($ca!==null&&count($ca)>0&&!empty($row["company_id"])&&!in_array((int)$row["company_id"],$ca,true)) return false;
  if($ca!==null&&count($ca)>0&&$table==="companies"&&!in_array((int)$row["id"],$ca,true)) return false;
  $ba=self::branchAccess($u);
  if($ba!==null&&count($ba)>0&&!empty($row["branch_id"])&&!in_array((int)$row["branch_id"],$ba,true)) return false;
  if($ba!==null&&count($ba)>0&&$table==="branches"&&!in_array((int)$row["id"],$ba,true)) return false;
  // Employee self-service: employees only see their own sensitive records.
  $roles=self::roles($u["id"]);
  if(in_array("employee",$roles,true)&&count($roles)===1){
    $ownTables=["payslips","payroll_items","leave_requests","leave_balances","attendance_records","employee_documents","expenses","salary_structures","break_requests","performance_reviews","disciplinary_records","employee_training","shift_assignments","task_assignments","asset_assignments"];
    if(in_array($table,$ownTables,true)&&(!empty($u["employee_id"])===false||(int)($row["employee_id"]??0)!==(int)$u["employee_id"])) return false;
    if($table==="employees"&&(int)$row["id"]!==(int)($u["employee_id"]??0)) return false;
    if($table==="messages"&&(int)($row["sender_id"]??0)!==(int)$u["id"]&&(int)($row["recipient_id"]??0)!==(int)$u["id"]) return false;
    if($table==="tasks"&&!empty($row["assigned_employee_id"])&&(int)$row["assigned_employee_id"]!==(int)($u["employee_id"]??0)) return false;
  }
  return true;
 }
 // SQL scope fragment + params for list queries.
 public static function scopeSql($table){
  $u=self::user(); $where=[];$params=[];
  if(!$u) return ["1=0",[]];
  if(!self::isSuper($u)){
    if($table==="organisations"){ $where[]="id=?"; $params[]=$u["organisation_id"]; }
    elseif(in_array("organisation_id",Model::tableColumns($table),true)){ $where[]="organisation_id=?"; $params[]=$u["organisation_id"]; }
    $ca=self::companyAccess($u); $cols=Model::tableColumns($table);
    if($ca!==null&&count($ca)>0){ if($table==="companies"){ $where[]="id IN (".implode(",",array_fill(0,count($ca),"?")).")"; $params=array_merge($params,$ca); } elseif(in_array("company_id",$cols,true)){ $where[]="(company_id IS NULL OR company_id IN (".implode(",",array_fill(0,count($ca),"?"))."))"; $params=array_merge($params,$ca); } }
    $ba=self::branchAccess($u);
    if($ba!==null&&count($ba)>0){ if($table==="branches"){ $where[]="id IN (".implode(",",array_fill(0,count($ba),"?")).")"; $params=array_merge($params,$ba); } elseif(in_array("branch_id",$cols,true)){ $where[]="(branch_id IS NULL OR branch_id IN (".implode(",",array_fill(0,count($ba),"?"))."))"; $params=array_merge($params,$ba); } }
    $roles=self::roles($u["id"]);
    if(in_array("employee",$roles,true)&&count($roles)===1){
      $ownTables=["payslips","payroll_items","leave_requests","leave_balances","attendance_records","employee_documents","expenses","salary_structures","performance_reviews","disciplinary_records","employee_training","shift_assignments","task_assignments","asset_assignments","break_requests","employee_availability","attendance_adjustments","shift_swap_requests","onboarding_tasks"];
      if(in_array($table,$ownTables,true)){ $where[]="employee_id=?"; $params[]=$u["employee_id"]?:0; }
      if($table==="employees"){ $where[]="id=?"; $params[]=$u["employee_id"]?:0; }
      if($table==="messages"){ $where[]="(sender_id=? OR recipient_id=?)"; $params[]=$u["id"]; $params[]=$u["id"]; }
      if($table==="tasks"){ $where[]="assigned_employee_id=?"; $params[]=$u["employee_id"]?:0; }
      if($table==="users"){ $where[]="id=?"; $params[]=$u["id"]; }
    }
  }
  return [$where?implode(" AND ",$where):"1=1",$params];
 }
}
