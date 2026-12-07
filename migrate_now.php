<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

file_put_contents('migration_log.txt', "Starting migration...\n");

try {
    require __DIR__.'/vendor/autoload.php';
    $app = require_once __DIR__.'/bootstrap/app.php';
    
    $kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
    $kernel->bootstrap();
    
    file_put_contents('migration_log.txt', "Laravel booted successfully.\n", FILE_APPEND);

    // Run the migration
    \Illuminate\Support\Facades\Artisan::call('migrate:fresh', ['--force' => true]);
    
    $output = \Illuminate\Support\Facades\Artisan::output();
    file_put_contents('migration_log.txt', "MIGRATION OUTPUT:\n" . $output . "\n", FILE_APPEND);
    
} catch (\Throwable $e) {
    file_put_contents('migration_log.txt', "ERROR: " . $e->getMessage() . "\n", FILE_APPEND);
}