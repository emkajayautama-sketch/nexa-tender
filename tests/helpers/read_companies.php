<?php
require_once __DIR__ . '/../../app/Models/Company.php';

use App\Models\Company;

$companies = Company::all();
echo count($companies) . PHP_EOL;
