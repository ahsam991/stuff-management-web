<?php
namespace App\Controllers;
use App\Models\Model; use App\Services\AuthService; use App\Middleware\AuthMiddleware;
class PayrollController extends BaseController{
 public function generateForm(){ AuthMiddleware::requirePermission("payroll.create"); $this->view("payroll/generate",[]); }
 public function generate(){ $u=AuthMiddleware::requirePermission("payroll.create"); csrf_check();
  $periodId=(int)($_POST["period_id"]??0); $companyId=(int)($_POST["company_id"]??0);
  $period=Model::find("payroll_periods",$periodId); $company=Model::find("companies",$companyId);
  if(!$period||!$company||!AuthService::canAccessRecord($period,"payroll_periods")||!AuthService::canAccessRecord($company,"companies")) abort(403,"Access denied");
  $dup=Model::one("SELECT id FROM payroll_runs WHERE period_id=? AND company_id=? AND status<>'cancelled' AND deleted_at IS NULL",[$periodId,$companyId]);
  if($dup){ flash("error","Payroll already generated for this period/company (run #".$dup["id"]."). Cancel that run first if you must regenerate — this prevents double payment."); redirect("payroll-runs/".$dup["id"]); }
  $pdo=\App\Models\Database::pdo(); $pdo->beginTransaction();
  try{
   $runId=Model::insert("payroll_runs",["organisation_id"=>$company["organisation_id"],"company_id"=>$companyId,"period_id"=>$periodId,"status"=>"draft","generated_by"=>$u["id"],"notes"=>"Generated from approved attendance. NOT a statutory HMRC PAYE/NI calculation — tax/NI entered manually."]);
   $employees=Model::query("SELECT * FROM employees WHERE company_id=? AND deleted_at IS NULL AND employment_status<>'left'",[$companyId]);
   $tg=0;$td=0;$tn=0;
   foreach($employees as $emp){
    $sal=Model::one("SELECT * FROM salary_structures WHERE employee_id=? AND deleted_at IS NULL AND status='active' ORDER BY effective_from DESC,id DESC LIMIT 1",[$emp["id"]]);
    $hourly=0;$otRate=0; if($sal){ $hourly=(float)$sal["hourly_rate"]; if(!$hourly&&$sal["amount"]){ $hourly=match($sal["salary_type"]){ "monthly"=>(float)$sal["amount"]/160, "weekly"=>(float)$sal["amount"]/40, "daily"=>(float)$sal["amount"]/8, default=>(float)$sal["amount"] }; } $otRate=(float)$sal["overtime_rate"]?:$hourly*1.5; }
    $att=Model::one("SELECT COALESCE(SUM(worked_minutes),0) w,COALESCE(SUM(overtime_minutes),0) o FROM attendance_records WHERE employee_id=? AND status='approved' AND work_date BETWEEN ? AND ? AND deleted_at IS NULL",[$emp["id"],$period["start_date"],$period["end_date"]]);
    $worked=(int)$att["w"]; $ot=(int)$att["o"]; $reg=max(0,$worked-$ot);
    // Monthly salaried staff with no attendance still get base amount as regular pay via minutes equivalent
    if($worked===0&&$sal&&$sal["salary_type"]==="monthly"){ $reg=160*60; }
    $crud=new CrudController(); $item=$crud->calcPayrollItem(["run_id"=>$runId,"employee_id"=>$emp["id"],"company_id"=>$companyId,"branch_id"=>$emp["branch_id"],"regular_minutes"=>$reg,"overtime_minutes"=>$ot,"hourly_rate"=>round($hourly,2),"overtime_rate"=>round($otRate,2),"bonus"=>0,"commission"=>0,"holiday_pay"=>0,"tax_amount"=>0,"ni_amount"=>0,"other_deductions"=>0,"advance_deduction"=>0,"status"=>"draft"]);
    $item["organisation_id"]=$company["organisation_id"]; $itemId=Model::insert("payroll_items",$item);
    Model::insert("payslips",["organisation_id"=>$company["organisation_id"],"payroll_item_id"=>$itemId,"employee_id"=>$emp["id"],"company_id"=>$companyId,"period_id"=>$periodId,"payslip_number"=>"PS-".date("Ym")."-".$itemId,"gross_pay"=>$item["gross_pay"],"total_deductions"=>round($item["gross_pay"]-$item["net_pay"],2),"net_pay"=>$item["net_pay"],"status"=>"issued","issued_at"=>now_sql()]);
    $tg+=$item["gross_pay"]; $tn+=$item["net_pay"]; $td+=($item["gross_pay"]-$item["net_pay"]);
    if(!empty($emp["user_id"])) AuthService::notify($emp["user_id"],$company["organisation_id"],"Payslip available","Your payslip for ".$period["name"]." is ready.","payslips","payroll");
   }
   Model::update("payroll_runs",$runId,["total_gross"=>round($tg,2),"total_deductions"=>round($td,2),"total_net"=>round($tn,2)]);
   $pdo->commit();
  }catch(\Throwable $e){ $pdo->rollBack(); flash("error","Payroll generation failed: ".$e->getMessage()); redirect("payroll/generate"); }
  AuthService::audit("payroll_generate","payroll_runs",$runId,"Payroll generated"); flash("success","Payroll draft generated from approved attendance. Review tax/NI/deductions manually before approval."); redirect("payroll-runs/".$runId);
 }
 public function approveRun($id){ $u=AuthMiddleware::requirePermission("payroll.approve"); csrf_check(); $r=Model::find("payroll_runs",(int)$id); if(!$r||!AuthService::canAccessRecord($r,"payroll_runs")) abort(403,"Access denied");
  $decision=$_POST["decision"]??"approved";
  if($decision==="paid"){ Model::update("payroll_runs",(int)$id,["status"=>"paid"]); foreach(Model::query("SELECT * FROM payroll_items WHERE run_id=? AND deleted_at IS NULL",[$id]) as $it){ Model::update("payroll_items",$it["id"],["status"=>"paid"]); Model::insert("payroll_payments",["organisation_id"=>$r["organisation_id"],"payroll_item_id"=>$it["id"],"employee_id"=>$it["employee_id"],"company_id"=>$r["company_id"],"amount"=>$it["net_pay"],"payment_method"=>$_POST["payment_method"]??"bank_transfer","paid_at"=>now_sql(),"status"=>"paid"]); } }
  else Model::update("payroll_runs",(int)$id,["status"=>$decision,"approved_by"=>$u["id"],"approved_at"=>now_sql()]);
  AuthService::audit("payroll_".$decision,"payroll_runs",(int)$id,"Payroll ".$decision); flash("success","Payroll run ".$decision."."); redirect("payroll-runs/".$id); }
 public function payslipPrint($id){ AuthMiddleware::requirePermission("payroll.view"); $r=Model::find("payslips",(int)$id); if(!$r||!AuthService::canAccessRecord($r,"payslips")) abort(403,"You cannot view this payslip.");
  $item=Model::find("payroll_items",(int)$r["payroll_item_id"]); $emp=Model::find("employees",(int)$r["employee_id"]); $company=Model::find("companies",(int)$r["company_id"]); $period=$r["period_id"]?Model::find("payroll_periods",(int)$r["period_id"]):null;
  $this->plain("payroll/payslip",["slip"=>$r,"item"=>$item,"emp"=>$emp,"company"=>$company,"period"=>$period]); }
}
