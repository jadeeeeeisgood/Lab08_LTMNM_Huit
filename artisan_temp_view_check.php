<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$ctrl = new App\Http\Controllers\ReportController();
$resp = $ctrl->expensiveProducts();
$html = $resp->render();
// print first 400 chars
echo substr(strip_tags($html), 0, 400);
