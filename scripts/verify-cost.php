<?php
declare(strict_types=1);
require __DIR__ . '/../src/Config/rates.php';
require __DIR__ . '/../src/Services/RentalCostCalculator.php';

$cases = [
    ['label' => 'Worked example (30h, 800km, RM 2.05, 2 days)',
        'hours' => 30.0, 'km' => 800.0, 'fuel' => 2.05, 'days' => 2,
        'expect' => ['rental_cost' => 1500.0, 'maintenance_cost' => 300.0, 'fuel_cost' => 205.0, 'grand_total' => 2005.0]],
    ['label' => 'Single day (4h, 100km, RM 2.50, 1 day)',
        'hours' => 4.0, 'km' => 100.0, 'fuel' => 2.50, 'days' => 1,
        'expect' => ['rental_cost' => 200.0, 'maintenance_cost' => 200.0, 'fuel_cost' => 31.25, 'grand_total' => 431.25]],
    ['label' => 'Rounded up 0.5h (4.25h rounds to 4.5h)',
        'hours' => 4.25, 'km' => 100.0, 'fuel' => 2.0, 'days' => 1,
        'expect' => ['rental_cost' => 225.0, 'maintenance_cost' => 200.0, 'fuel_cost' => 25.0, 'grand_total' => 450.0]],
    ['label' => 'Days 2-4 tier (3 days)',
        'hours' => 8.0, 'km' => 50.0, 'fuel' => 2.0, 'days' => 3,
        'expect' => ['rental_cost' => 400.0, 'maintenance_cost' => 400.0, 'fuel_cost' => 12.5, 'grand_total' => 812.5]],
    ['label' => 'Day 5+ tier (7 days)',
        'hours' => 16.0, 'km' => 50.0, 'fuel' => 2.0, 'days' => 7,
        'expect' => ['rental_cost' => 800.0, 'maintenance_cost' => 650.0, 'fuel_cost' => 12.5, 'grand_total' => 1462.5]],
];

$calc = new App\Services\RentalCostCalculator();
$pass = 0; $fail = 0;

foreach ($cases as $c) {
    $got = $calc->calculate($c['hours'], $c['km'], $c['fuel'], $c['days']);
    $ok = true;
    foreach ($c['expect'] as $k => $v) {
        if (abs($got[$k] - $v) > 0.005) {
            $ok = false;
            break;
        }
    }
    if ($ok) {
        $pass++;
        echo "  PASS  {$c['label']}\n";
    } else {
        $fail++;
        echo "  FAIL  {$c['label']}\n";
        echo "        got: " . json_encode($got) . "\n";
        echo "        exp: " . json_encode($c['expect']) . "\n";
    }
}

echo "\nTotal: $pass passed, $fail failed\n";
exit($fail > 0 ? 1 : 0);