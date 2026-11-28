<?php
// Upload temporarily to public_html/install.php, visit once with ?key=RA_INIT_2026, then DELETE immediately.
if (($_GET['key'] ?? '') !== 'RA_INIT_2026') {
    http_response_code(403);
    exit('Forbidden');
}

require __DIR__.'/../timesheet_core/vendor/autoload.php';
$app = require_once __DIR__.'/../timesheet_core/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;

echo "<pre>";
echo "=== Running Database Migrations ===\n";
Artisan::call('migrate', ['--force' => true]);
echo Artisan::output();

echo "=== Linking Storage ===\n";
Artisan::call('storage:link');
echo Artisan::output();

echo "=== Creating Default Manager Account ===\n";
User::firstOrCreate(
    ['email' => 'manager@ratransport.co.uk'],
    [
        'name' => 'Transport Manager',
        'password' => Hash::make('ChangeMeImmediately123!'),
        'role' => 'manager',
    ]
);

Artisan::call('optimize');
echo "\nSetup Complete! DELETE install.php IMMEDIATELY via SFTP/cPanel.</pre>";
