<?php $viewFile=base_path("resources/views/".$view.".php"); $roles=$user?\App\Services\AuthService::roles($user["id"]):[]; $unread=0; if($user){ try{ $unread=(int)\App\Models\Model::scalar("SELECT COUNT(*) FROM notifications WHERE user_id=? AND is_read=0 AND deleted_at IS NULL",[$user["id"]]); }catch(Throwable $e){} }
$groups=[]; $empOnly=\App\Services\AuthService::isEmployeeOnly($user); $allowed=\App\Services\AuthService::employeeAllowedSlugs(); foreach($modules as $slug=>$m){ if($empOnly&&!in_array($slug,$allowed,true)) continue; if(\App\Services\AuthService::can($m["permission"].".view")) $groups[$m["group"]][$slug]=$m; }
$current=trim(parse_url($_SERVER["REQUEST_URI"]??"",PHP_URL_PATH),"/"); ?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?=e($title??app_name())?> · <?=e(app_name())?></title><link rel="stylesheet" href="<?=e(app_url("assets/css/app.css"))?>">
<style>:root{--brand:<?=e(primary_color())?>}</style></head><body>
<div class="shell">
<aside class="sidebar" id="sidebar"><button class="sidebar-close" id="menuClose" aria-label="Close menu"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
 <div class="brand"><div class="brand-mark"><?=e(mb_substr(setting("logo_text",app_name()),0,1))?></div><div><strong><?=e(app_name())?></strong><small>Staff &amp; Workforce</small></div></div>
 <nav aria-label="Main">
  <a href="<?=e(app_url("dashboard"))?>" class="<?=str_contains($current,"dashboard")?"active":""?>"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><rect x="3" y="3" width="7.5" height="7.5" rx="1.5"/><rect x="13.5" y="3" width="7.5" height="7.5" rx="1.5"/><rect x="3" y="13.5" width="7.5" height="7.5" rx="1.5"/><rect x="13.5" y="13.5" width="7.5" height="7.5" rx="1.5"/></svg>Dashboard</a>
  <a href="<?=e(app_url("notifications"))?>"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" aria-hidden="true"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.9 1.9 0 0 0 3.4 0"/></svg>Notifications <?php if($unread):?><span class="pill"><?=$unread?></span><?php endif;?></a>
  <?php if(!$empOnly&&\App\Services\AuthService::can("reports.view")):?><a href="<?=e(app_url("reports"))?>"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 3v17h17"/><path d="M8 16l3.5-4.5 3 2.5 5-6"/></svg>Reports</a><?php endif;?>
  <?php if(!$empOnly&&\App\Services\AuthService::can("payroll.create")):?><a href="<?=e(app_url("payroll/generate"))?>"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><rect x="2.5" y="6" width="19" height="12" rx="2"/><circle cx="12" cy="12" r="2.6"/></svg>Generate payroll</a><?php endif;?>
  <?php foreach($groups as $g=>$items):?><div class="nav-group"><?=e($g)?></div>
   <?php foreach($items as $slug=>$m):?><a href="<?=e(app_url($slug))?>" class="<?=str_starts_with($current,$slug)?"active":""?>"><?=e($m["label"])?></a><?php endforeach;?>
  <?php endforeach;?>
  <?php if(\App\Services\AuthService::can("settings.view")):?><div class="nav-group">System</div><a href="<?=e(app_url("settings-page"))?>"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" aria-hidden="true"><path d="M4 7h9M17 7h3M4 17h3M11 17h9"/><circle cx="15" cy="7" r="2"/><circle cx="9" cy="17" r="2"/></svg>Branding &amp; settings</a><?php endif;?>
 </nav>
</aside>
<div class="main">
 <header class="topbar"><button class="icon-btn" id="menuBtn" aria-label="Open menu"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg></button>
  <div class="top-title"><?=e($title??"Dashboard")?></div>
  <div class="userbox"><span><?=e($user["name"]??"")?><small><?=e(implode(", ",array_map("labelize",$roles)))?></small></span>
  <form method="post" action="<?=e(app_url("logout"))?>"><?=csrf_field()?><button class="btn btn-ghost" type="submit">Log out</button></form></div>
 </header>
 <main class="content">
  <?php foreach(flashes() as $fl):?><div class="alert alert-<?=e($fl["type"])?>" role="status"><?=e($fl["msg"])?></div><?php endforeach;?>
  <?= $content ?? "" ?>
  <footer class="foot"><?=e(app_name())?> v1.1 · Payroll records only — not a statutory HMRC PAYE/NI engine.</footer>
 </main>
</div></div>
<script src="<?=e(app_url("assets/js/app.js"))?>"></script></body></html>
