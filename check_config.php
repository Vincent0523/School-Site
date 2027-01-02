<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

var_dump(config('app.school.name'));
var_dump(config('app.school.phone'));
var_dump(config('app.school.email'));