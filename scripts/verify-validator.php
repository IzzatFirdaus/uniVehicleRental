<?php
declare(strict_types=1);
require __DIR__ . '/../src/Services/FormValidator.php';

$baseValid = [
    'vehicleType'    => 'Bas',
    'namaPemohon'    => 'Pn. Aishah',
    'noPekerja'      => 'STAFF001',
    'noTelefon'      => '0123456789',
    'tarikhSewaan'   => date('Y-m-d'),
    'masaMula'       => '08:00',
    'masaTamat'      => '14:00',
    'masaBertolak'   => '08:30',
    'masaBalik'      => '18:00',
    'tempatMenunggu' => 'UiTM Shah Alam',
    'destinasi'      => 'UiTM Machang',
];

$cases = [
    ['label' => 'All valid (single day)',
        'data' => $baseValid,
        'expectValid' => true],

    ['label' => 'All valid (multi-day with valid tarikhKembali)',
        'data' => array_merge($baseValid, [
            'tarikhKembali' => date('Y-m-d', strtotime('+3 days')),
        ]),
        'expectValid' => true],

    ['label' => 'Missing applicant name',
        'data' => array_merge($baseValid, ['namaPemohon' => '']),
        'expectValid' => false,
        'expectField' => 'namaPemohon'],

    ['label' => 'Past date rejected',
        'data' => array_merge($baseValid, ['tarikhSewaan' => '2000-01-01']),
        'expectValid' => false,
        'expectField' => 'tarikhSewaan'],

    ['label' => 'tarikhKembali before tarikhSewaan rejected',
        'data' => array_merge($baseValid, [
            'tarikhSewaan'  => '2026-10-10',
            'tarikhKembali' => '2026-10-08',
        ]),
        'expectValid' => false,
        'expectField' => 'tarikhKembali'],

    ['label' => 'time_until before time_from',
        'data' => array_merge($baseValid, [
            'masaMula'  => '14:00',
            'masaTamat' => '08:00',
        ]),
        'expectValid' => false,
        'expectField' => 'masaTamat'],

    ['label' => 'Negative km rejected',
        'data' => array_merge($baseValid, ['jarakSebenar' => '-50']),
        'expectValid' => false,
        'expectField' => 'jarakSebenar'],

    ['label' => 'Diesel <= 0 rejected',
        'data' => array_merge($baseValid, ['hargaDieselSemasa' => '0']),
        'expectValid' => false,
        'expectField' => 'hargaDieselSemasa'],

    ['label' => 'Future date ok',
        'data' => array_merge($baseValid, [
            'tarikhSewaan' => date('Y-m-d', strtotime('+5 days')),
        ]),
        'expectValid' => true],
];

$v = new App\Services\FormValidator();
$pass = 0; $fail = 0;

foreach ($cases as $c) {
    $r = $v->validate($c['data']);
    $ok = $r['valid'] === $c['expectValid'];
    if ($ok && isset($c['expectField'])) {
        $ok = isset($r['errors'][$c['expectField']]);
    }
    if ($ok) {
        $pass++;
        echo "  PASS  {$c['label']}\n";
    } else {
        $fail++;
        echo "  FAIL  {$c['label']}\n";
        echo "        got: " . json_encode($r) . "\n";
        echo "        expected valid=" . ($c['expectValid'] ? 'true' : 'false') . "\n";
    }
}

echo "\nTotal: $pass passed, $fail failed\n";
exit($fail > 0 ? 1 : 0);