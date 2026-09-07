<?php
declare(strict_types=1);
require __DIR__ . '/../src/Services/FormValidator.php';

$cases = [
    ['label' => 'All valid',
        'data' => [
            'vehicleType'    => 'Bas',
            'namaPemohon'    => 'Pn. Aishah',
            'noPekerja'      => 'STAFF001',
            'noTelefon'      => '0123456789',
            'tarikhSewaan'   => date('Y-m-d'),
            'tempatMenunggu' => 'UiTM Shah Alam',
            'masaMula'       => '08:00',
            'masaTamat'      => '14:00',
        ],
        'expectValid' => true],

    ['label' => 'Missing applicant name',
        'data' => [
            'vehicleType'    => 'Bas',
            'namaPemohon'    => '',
            'noPekerja'      => 'STAFF001',
            'noTelefon'      => '0123456789',
            'tarikhSewaan'   => date('Y-m-d'),
            'tempatMenunggu' => 'UiTM',
        ],
        'expectValid' => false,
        'expectField' => 'namaPemohon'],

    ['label' => 'Past date rejected',
        'data' => [
            'vehicleType'    => 'Bas',
            'namaPemohon'    => 'Test',
            'noPekerja'      => 'S1',
            'noTelefon'      => '0123456789',
            'tarikhSewaan'   => '2000-01-01',
            'tempatMenunggu' => 'UiTM',
        ],
        'expectValid' => false,
        'expectField' => 'tarikhSewaan'],

    ['label' => 'time_until before time_from',
        'data' => [
            'vehicleType'    => 'Bas',
            'namaPemohon'    => 'Test',
            'noPekerja'      => 'S1',
            'noTelefon'      => '0123456789',
            'tarikhSewaan'   => date('Y-m-d'),
            'tempatMenunggu' => 'UiTM',
            'masaMula'       => '14:00',
            'masaTamat'      => '08:00',
        ],
        'expectValid' => false,
        'expectField' => 'masaTamat'],

    ['label' => 'Negative km rejected',
        'data' => [
            'vehicleType'    => 'Bas',
            'namaPemohon'    => 'Test',
            'noPekerja'      => 'S1',
            'noTelefon'      => '0123456789',
            'tarikhSewaan'   => date('Y-m-d'),
            'tempatMenunggu' => 'UiTM',
            'jarakSebenar'   => '-50',
        ],
        'expectValid' => false,
        'expectField' => 'jarakSebenar'],

    ['label' => 'Future date ok',
        'data' => [
            'vehicleType'    => 'Bas',
            'namaPemohon'    => 'Test',
            'noPekerja'      => 'S1',
            'noTelefon'      => '0123456789',
            'tarikhSewaan'   => date('Y-m-d', strtotime('+5 days')),
            'tempatMenunggu' => 'UiTM',
        ],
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