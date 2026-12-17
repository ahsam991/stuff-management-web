<?php
namespace App\Controllers;
use App\Models\Model; use App\Services\AuthService; use App\Middleware\AuthMiddleware;
class ReportController extends BaseController{
 public function index(){ AuthMiddleware::requirePermission("reports.view");
  $from=$_GET["from"]??date("Y-m-01"); $to=$_GET["to"]??date("Y-m-d"); $companyId=(int)($_GET["company_id"]??0); $branchId=(int)($_GET["branch_id"]??0); $deptId=(int)($_GET["department_id"]??0);
  $filter=function($table,$dateCol=null) use($from,$to,$companyId,$branchId,$deptId){ [$scope,$p]=AuthService::scopeSql($table); $where=["deleted_at IS NULL","($scope)"]; $cols=Model::tableColumns($table);
   if($companyId&&in_array("company_id",$cols,true)){ $where[]="company_id=?"; $p[]=$companyId; } if($branchId&&in_array("branch_id",$cols,true)){ $where[]="branch_id=?"; $p[]=$branchId; } if($deptId&&in_array("department_id",$cols,true)){ $where[]="department_id=?"; $p[]=$deptId; }
   if($dateCol){ $where[]="`$dateCol` BETWEEN ? AND ?"; $p[]=$from; $p[]=$to; } return [implode(" AND ",$where),$p]; };
  $one=function($sql,$p){ try{ return Model::one($sql,$p); }catch(\Throwable $e){ return null; } };
  [$w,$p]=$filter("employees"); $emp=$one("SELECT COUNT(*) total,SUM(CASE WHEN employment_status='active' THEN 1 ELSE 0 END) active FROM employees WHERE $w",$p);
  [$w,$p]=$filter("attendance_records","work_date"); $att=$one("SELECT COUNT(*) records,COALESCE(SUM(worked_minutes),0) worked,COALESCE(SUM(overtime_minutes),0) overtime,SUM(CASE WHEN is_late=1 THEN 1 ELSE 0 END) late,SUM(CASE WHEN status='absent' THEN 1 ELSE 0 END) absent FROM attendance_records WHERE $w",$p);
  [$w,$p]=$filter("payroll_items"); $pay=$one("SELECT COALESCE(SUM(gross_pay),0) gross,COALESCE(SUM(net_pay),0) net,COALESCE(SUM(overtime_pay),0) overtime_pay FROM payroll_items WHERE $w",$p);
  [$w,$p]=$filter("expenses","expense_date"); $exp=$one("SELECT COUNT(*) total,COALESCE(SUM(amount),0) amount FROM expenses WHERE $w AND status IN ('approved','reimbursed')",$p);
  [$w,$p]=$filter("tasks"); $tasks=$one("SELECT COUNT(*) total,SUM(CASE WHEN status='completed' THEN 1 ELSE 0 END) completed FROM tasks WHERE $w",$p);
  [$w,$p]=$filter("employees"); $byDept=Model::query("SELECT COALESCE(d.name,'Unassigned') label,COUNT(*) value FROM employees e LEFT JOIN departments d ON d.id=e.department_id WHERE ".str_replace(["deleted_at","organisation_id","company_id","branch_id","department_id"],["e.deleted_at","e.organisation_id","e.company_id","e.branch_id","e.department_id"],$w)." GROUP BY d.name ORDER BY value DESC LIMIT 10",$p);
  if(($_GET["export"]??"")==="csv"){ if(!AuthService::can("reports.export")&&!AuthService::can("reports.view")) abort(403,"No export permission");
   header("Content-Type: text/csv"); header("Content-Disposition: attachment; filename=report-".$from."-".$to.".csv"); $out=fopen("php://output","w");
   fputcsv($out,["Report","From","To"]); fputcsv($out,["Summary",$from,$to]); fputcsv($out,[]);
   fputcsv($out,["Employees total",$emp["total"]??0]); fputcsv($out,["Employees active",$emp["active"]??0]);
   fputcsv($out,["Attendance records",$att["records"]??0]); fputcsv($out,["Worked minutes",$att["worked"]??0]); fputcsv($out,["Overtime minutes",$att["overtime"]??0]); fputcsv($out,["Late",$att["late"]??0]); fputcsv($out,["Absent",$att["absent"]??0]);
   fputcsv($out,["Payroll gross",$pay["gross"]??0]); fputcsv($out,["Payroll net",$pay["net"]??0]); fputcsv($out,["Expenses approved amount",$exp["amount"]??0]);
   fputcsv($out,["Tasks total",$tasks["total"]??0]); fputcsv($out,["Tasks completed",$tasks["completed"]??0]); fclose($out); exit; }
  $this->view("reports",["from"=>$from,"to"=>$to,"companyId"=>$companyId,"branchId"=>$branchId,"deptId"=>$deptId,"emp"=>$emp,"att"=>$att,"pay"=>$pay,"exp"=>$exp,"tasks"=>$tasks,"byDept"=>$byDept]);
 }
 public function settingsPage(){ AuthMiddleware::requirePermission("settings.view"); $this->view("settings",[]); }
 public function saveSettings(){ AuthMiddleware::requirePermission("settings.edit"); csrf_check(); $u=AuthService::user();
  foreach(["app_name","logo_text","primary_color","support_email"] as $k){ if(!isset($_POST[$k])) continue; $row=Model::one("SELECT * FROM system_settings WHERE setting_key=? AND organisation_id=? AND deleted_at IS NULL",[$k,$u["organisation_id"]]);
   if($row) Model::update("system_settings",$row["id"],["setting_value"=>trim($_POST[$k])]); else Model::insert("system_settings",["organisation_id"=>$u["organisation_id"],"setting_key"=>$k,"setting_value"=>trim($_POST[$k])]); }
  flash("success","Branding/settings saved."); redirect("settings-page"); }
 public function removeDemo(){ AuthMiddleware::requirePermission("settings.delete"); csrf_check(); $u=AuthService::user();
  $companies=Model::query("SELECT * FROM companies WHERE organisation_id=? AND name LIKE 'Demo %' AND deleted_at IS NULL",[$u["organisation_id"]]);
  $tables=["payroll_payments","payslips","payroll_items","payroll_runs","payroll_periods","salary_structures","break_requests","attendance_breaks","attendance_records","shift_assignments","shifts","leave_requests","leave_balances","employee_documents","expenses","tasks","assets","clients","employees","departments","branches"];
  foreach($companies as $c){ foreach($tables as $t){ try{ Model::query("UPDATE `$t` SET deleted_at=? WHERE company_id=? AND deleted_at IS NULL",[now_sql(),$c["id"]]); }catch(\Throwable $e){} } Model::softDelete("companies",$c["id"]); }
  Model::query("UPDATE users SET deleted_at=?,status='inactive' WHERE organisation_id=? AND email LIKE '%@demo.example' AND deleted_at IS NULL",[now_sql(),$u["organisation_id"]]);
  AuthService::audit("remove_demo","companies",null,"Demo data removed"); flash("success","Demo companies, demo users and their records removed (soft-deleted)."); redirect("settings-page"); }
}
