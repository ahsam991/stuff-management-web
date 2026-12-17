<?php
// Role => permission prefixes/actions. "*" = all actions for that module.
return [
 "platform-super-admin"=>["*"=>["*"]],
 "organisation-owner"=>["*"=>["*"]],
 "organisation-admin"=>["*"=>["*"]],
 "company-admin"=>["companies"=>["view","edit"],"branches"=>["*"],"departments"=>["*"],"positions"=>["*"],"employees"=>["*"],"attendance"=>["*"],"shifts"=>["*"],"payroll"=>["view","create","edit","export"],"leave"=>["*"],"recruitment"=>["*"],"documents"=>["*"],"hr"=>["*"],"communication"=>["*"],"tasks"=>["*"],"clients"=>["*"],"expenses"=>["*"],"assets"=>["*"],"reports"=>["*"],"users"=>["view","create","edit","assign"],"roles"=>["view"]],
 "hr-manager"=>["employees"=>["*"],"documents"=>["*"],"recruitment"=>["*"],"hr"=>["*"],"leave"=>["view","approve","reject","export"],"attendance"=>["view","export"],"shifts"=>["view"],"communication"=>["*"],"reports"=>["view","export"],"departments"=>["view"],"positions"=>["view","create","edit"],"branches"=>["view"],"companies"=>["view"]],
 "operations-manager"=>["attendance"=>["*"],"shifts"=>["*"],"tasks"=>["*"],"clients"=>["*"],"assets"=>["*"],"employees"=>["view"],"branches"=>["view"],"departments"=>["view"],"communication"=>["*"],"reports"=>["view","export"],"expenses"=>["view","approve"]],
 "branch-manager"=>["employees"=>["view","create","edit"],"attendance"=>["view","create","edit","approve","correct"],"shifts"=>["view","create","edit","approve","assign"],"leave"=>["view","approve","reject"],"tasks"=>["*"],"documents"=>["view","create","verify"],"expenses"=>["view","approve"],"assets"=>["view","edit"],"communication"=>["view","create"],"reports"=>["view","export"],"branches"=>["view"],"departments"=>["view"]],
 "department-manager"=>["employees"=>["view"],"attendance"=>["view","approve"],"shifts"=>["view","create","edit"],"leave"=>["view","approve","reject"],"tasks"=>["*"],"hr"=>["view","create","edit"],"communication"=>["view","create"],"reports"=>["view"]],
 "payroll-manager"=>["payroll"=>["*"],"employees"=>["view"],"attendance"=>["view","export"],"leave"=>["view"],"reports"=>["view","export"],"documents"=>["view","create"]],
 "finance-manager"=>["expenses"=>["*"],"payroll"=>["view","export","approve"],"clients"=>["view"],"reports"=>["view","export"],"assets"=>["view"]],
 "supervisor"=>["employees"=>["view"],"attendance"=>["view","create","approve"],"shifts"=>["view","assign"],"leave"=>["view"],"tasks"=>["view","create","edit"],"communication"=>["view","create"],"documents"=>["view"]],
 "employee"=>["employees"=>["view"],"attendance"=>["view","create"],"shifts"=>["view"],"leave"=>["view","create"],"documents"=>["view","create"],"payroll"=>["view"],"tasks"=>["view","edit"],"expenses"=>["view","create"],"communication"=>["view","create"],"assets"=>["view"],"hr"=>["view"]],
];
