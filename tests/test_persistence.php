<?php
require_once __DIR__ . '/../app/Models/Company.php';

use App\Models\Company;

Company::create([
    'name' => 'PT Uji Coba',
    'company_type' => 'PT',
    'address' => 'Bandung',
    'npwp' => '12345',
    'nib' => '67890',
    'director_name' => 'Budi',
    'phone' => '0812',
    'status' => 'active',
]);

$output = shell_exec('php ' . escapeshellarg(__DIR__ . '/helpers/read_companies.php') . ' 2>&1');
$lines = array_filter(array_map('trim', explode(PHP_EOL, (string) $output)));
$count = (int) end($lines);

if ($count !== 1) {
    fwrite(STDERR, "Expected persistence count 1, got $count\n");
    exit(1);
}

echo "Persistence OK\n";
