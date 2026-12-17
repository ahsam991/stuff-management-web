<?php
namespace App\Middleware;
class CsrfMiddleware{ public static function handle(){ csrf_check(); } }
