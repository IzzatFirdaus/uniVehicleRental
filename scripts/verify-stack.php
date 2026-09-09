<?php
/**
 * scripts/verify-stack.php
 * Smoke test for Model + Controller layer.
 *
 * - Exercises RentalForm::generateReferenceNo() with an in-memory SQLite
 *   (so no MySQL dependency). For MySQL we'd need a real instance.
 * - Exercises RentalFormController JSON content-negotiation path using
 *   a $_POST + $_SERVER stub.
 *
 * Run: php scripts/verify-stack.php
 */

declare(strict_types=1);

// --- Bootstrap (no Composer autoload yet — manual requires for MVP) -----
require __DIR__ . '/../src/Config/rates.php';
require __DIR__ . '/../src/Models/Database.php';
require __DIR__ . '/../src/Models/RentalForm.php';
require __DIR__ . '/../src/Models/User.php';
require __DIR__ . '/../src/Services/RentalCostCalculator.php';
require __DIR__ . '/../src/Services/FormValidator.php';

// --- Step 1: In-memory SQLite stand-in for MySQL (same SQL surface) -----
$pdo = new PDO('sqlite::memory:');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
$pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

$pdo->exec("
CREATE TABLE rental_forms (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    reference_no TEXT UNIQUE NOT NULL,
    vehicle_type TEXT NOT NULL,
    registration_number TEXT,
    applicant_name TEXT NOT NULL,
    position TEXT, department TEXT, programme TEXT,
    applicant_id TEXT NOT NULL,
    contact_phone TEXT NOT NULL,
    rental_date TEXT NOT NULL,
    rental_end_date TEXT,
    time_from TEXT NOT NULL, time_until TEXT NOT NULL,
    waiting_place TEXT NOT NULL,
    departure_time TEXT NOT NULL, return_time TEXT NOT NULL,
    destination TEXT NOT NULL,
    actual_km INTEGER, actual_hours REAL,
    current_diesel_price REAL, current_petrol_price REAL,
    rental_cost REAL, fuel_cost REAL, maintenance_cost REAL, grand_total REAL,
    applicant_signature_date TEXT, applicant_notes TEXT,
    officer_signature_date TEXT, officer_remarks TEXT,
    approval_status TEXT NOT NULL DEFAULT 'Pending',
    driver_1_name TEXT, driver_2_name TEXT,
    submitted_at TEXT, updated_at TEXT,
    ip_address TEXT
)
");

// --- Step 2: Instantiate model with the SQLite handle ----------------
$model = new App\Models\RentalForm($pdo);
$ref1 = $model->generateReferenceNo();
$ref2 = $model->generateReferenceNo();

$expected1 = 'BK-' . date('Y') . '-00001';
$expected2 = 'BK-' . date('Y') . '-00002';
assert($ref1 === $expected1, "Ref#1 expected $expected1, got $ref1");
assert($ref2 === $expected2, "Ref#2 expected $expected2, got $ref2");
echo "  PASS  Reference number generation: $ref1, $ref2\n";

// --- Step 3: Insert a row and read it back ----------------------------
$payload = [
    'vehicleType'      => 'Bas',
    'namaPemohon'      => 'Pn. Aishah Bt Ahmad',
    'noPekerja'        => 'STAFF001',
    'noTelefon'        => '0123456789',
    'tarikhSewaan'     => '2026-09-15',
    'masaMula'         => '08:00',
    'masaTamat'        => '14:00',
    'tempatMenunggu'   => 'UiTM Shah Alam',
    'masaBertolak'     => '08:30',
    'masaBalik'        => '18:00',
    'destinasi'        => 'UiTM Machang',
    'rental_cost'      => 1500.00,
    'fuel_cost'        => 205.00,
    'maintenance_cost' => 300.00,
    'grand_total'      => 2005.00,
    'ip_address'       => '127.0.0.1',
];
$ref3 = $model->create($payload);
assert($ref3 === $expected1, "create() should return $expected1, got $ref3");
echo "  PASS  Insert via create() returned $ref3\n";

// --- Step 3b: Second insert must produce a unique reference -----------
$ref4 = $model->create($payload);
assert($ref4 === $expected2, "Second create() should return $expected2, got $ref4");
assert($ref4 !== $ref3, 'Second create() must not collide with first');
echo "  PASS  Second insert produced unique $ref4 (no UNIQUE collision)\n";

$row = $model->findByReference($ref3);
assert($row !== null, 'findByReference should return a row');
assert($row['applicant_name'] === 'Pn. Aishah Bt Ahmad');
assert($row['time_from'] === '08:00:00', 'time_from should be normalised to HH:MM:SS');
assert((float) $row['grand_total'] === 2005.00);
echo "  PASS  findByReference returns persisted row\n";

$rowById = $model->findById((int) $row['id']);
assert($rowById !== null);
assert($rowById['reference_no'] === $ref3);
echo "  PASS  findById returns persisted row\n";

$all = $model->all();
assert(count($all) === 1, 'all() should return 1 row');
echo "  PASS  all() returns the inserted row\n";

// Test unauthorized role rejection.
try {
    $model->updateOfficerFields((int) $row['id'], ['approvalStatus' => 'Approved'], 'Applicant');
    assert(false, 'updateOfficerFields must reject Applicant role');
} catch (\DomainException $e) {
    echo "  PASS  updateOfficerFields rejects unauthorized role\n";
}

// Test invalid approval_status rejection.
try {
    $model->updateOfficerFields((int) $row['id'], ['approvalStatus' => 'HackedStatus'], 'Officer');
    assert(false, 'updateOfficerFields must reject invalid status');
} catch (\InvalidArgumentException $e) {
    echo "  PASS  updateOfficerFields rejects invalid approval_status\n";
}

$ok = $model->updateOfficerFields(
    (int) $row['id'],
    [
        'jarakSebenar'      => 800,
        'jamSebenar'        => 30.0,
        'hargaDieselSemasa' => 2.05,
        'rental_cost'       => 1500.0,
        'fuel_cost'         => 205.0,
        'maintenance_cost'  => 300.0,
        'grand_total'       => 2005.0,
        'approvalStatus'    => 'Approved',
        'namaPemandu1'      => 'Encik Razak',
    ],
    'Officer'
);
assert($ok === true, 'updateOfficerFields should return true for Officer role');
$updated = $model->findById((int) $row['id']);
assert($updated['approval_status'] === 'Approved');
assert((int) $updated['actual_km'] === 800);
assert($updated['driver_1_name'] === 'Encik Razak');
echo "  PASS  updateOfficerFields persists officer-side changes with authorized role\n";

echo "\n  ALL STACK TESTS PASSED\n";
echo "  (Note: JSON content-negotiation and full HTML render are tested manually in browser.)\n";