<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$ctrl = new App\Http\Controllers\ReportController();

echo "=== expensiveProducts ===\n";
$res = $ctrl->expensiveProducts();
print_r($res->getData());

echo "\n=== categoryCounts ===\n";
$res = $ctrl->categoryCounts();
print_r($res->getData());

echo "\n=== studentsWithCourseCount ===\n";
$res = $ctrl->studentsWithCourseCount();
print_r($res->getData());
