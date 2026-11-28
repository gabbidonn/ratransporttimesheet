<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Point these three paths to /home/<cpanel_user>/timesheet_core/
if (file_exists($maintenance = __DIR__.'/../timesheet_core/storage/framework/maintenance.php')) {
    require $maintenance;
}

require __DIR__.'/../timesheet_core/vendor/autoload.php';

(require_once __DIR__.'/../timesheet_core/bootstrap/app.php')
    ->handleRequest(Request::capture());
