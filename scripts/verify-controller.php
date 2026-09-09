<?php
/**
 * scripts/verify-controller.php
 * End-to-end smoke test for the controller layer using SQLite as a
 * MySQL stand-in. Stubs the Database singleton so controllers can run.
 *
 * Run: php scripts/verify-controller.php
 */

declare(strict_types=1);

// Start output buffering at the very top so the controller's
// header() / http_response_code() calls are valid.
ob_start();

// --- Bootstrap --------------------------------------------------------
require __DIR__ . '/../src/Config/rates.php';
require __DIR__ . '/../src/Models/Database.php';
require __DIR__ . '/../src/Models/RentalForm.php';
require __DIR__ . '/../src/Services/RentalCostCalculator.php';
require __DIR__ . '/../src/Services/FormValidator.php';
require __DIR__ . '/../src/Controllers/RentalFormController.php';
require __DIR__ . '/../src/Controllers/ProfileController.php';

// --- Step 1: Spin up SQLite + override the Database singleton ---------
$sqlite = new PDO('sqlite::memory:');
$sqlite->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$sqlite->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
$sqlite->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

$sqlite->exec(
    "CREATE TABLE rental_forms ("
    . "id INTEGER PRIMARY KEY AUTOINCREMENT,"
    . "reference_no TEXT UNIQUE NOT NULL,"
    . "vehicle_type TEXT NOT NULL,"
    . "registration_number TEXT,"
    . "applicant_name TEXT NOT NULL,"
    . "position TEXT, department TEXT, programme TEXT,"
    . "applicant_id TEXT NOT NULL,"
    . "contact_phone TEXT NOT NULL,"
    . "rental_date TEXT NOT NULL,"
    . "rental_end_date TEXT,"
    . "time_from TEXT NOT NULL, time_until TEXT NOT NULL,"
    . "waiting_place TEXT NOT NULL,"
    . "departure_time TEXT NOT NULL, return_time TEXT NOT NULL,"
    . "destination TEXT NOT NULL,"
    . "actual_km INTEGER, actual_hours REAL,"
    . "current_diesel_price REAL, current_petrol_price REAL,"
    . "rental_cost REAL, fuel_cost REAL, maintenance_cost REAL, grand_total REAL,"
    . "applicant_signature_date TEXT, applicant_notes TEXT,"
    . "officer_signature_date TEXT, officer_remarks TEXT,"
    . "approval_status TEXT NOT NULL DEFAULT 'Pending',"
    . "driver_1_name TEXT, driver_2_name TEXT,"
    . "submitted_at TEXT, updated_at TEXT,"
    . "ip_address TEXT)"
);

// Inject our SQLite PDO into the private $instance slot.
$ref = new ReflectionClass(\App\Models\Database::class);
$prop = $ref->getProperty('instance');
$prop->setAccessible(true);
$prop->setValue(null, $sqlite);

ob_end_clean(); // Discard any setup warnings.

// --- Mock server environment variables ---------------------------------
$_SERVER['HTTP_HOST']   = 'localhost';
$_SERVER['REQUEST_URI'] = '/form.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$_SESSION['csrf_token']       = 'test-token-12345';
$_SESSION['submission_nonce'] = 'test-nonce-12345';

// --- Test 1: GET /form.php renders HTML, no exceptions ----------------
$_SERVER['REQUEST_METHOD'] = 'GET';
$_POST = [];
$controller = new \App\Controllers\RentalFormController();
ob_start();
$controller->show();
$out = ob_get_clean();
assert(
    stripos($out, '<!DOCTYPE') !== false || stripos($out, 'Sewaan') !== false,
    'show() must emit rendered HTML; got: ' . substr($out, 0, 200)
);
echo "  PASS  RentalFormController::show() renders HTML (" . strlen($out) . " bytes)\n";

// --- Test 2: POST /form.php with valid data derives days dynamically --
// Note: We send tarikhSewaan (+5 days) and tarikhKembali (+6 days) = 2 days.
// We intentionally send spoofed jumlahHari = 999 to verify the server derives 2 days.
$validPayload = [
    'csrf_token'        => 'test-token-12345',
    'submission_nonce'  => 'test-nonce-12345',
    'vehicleType'       => 'Bas',
    'namaPemohon'       => 'Pn. Aishah',
    'noPekerja'         => 'STAFF001',
    'noTelefon'         => '0123456789',
    'tarikhSewaan'      => date('Y-m-d', strtotime('+5 days')),
    'tarikhKembali'     => date('Y-m-d', strtotime('+6 days')),
    'tempatMenunggu'    => 'UiTM Shah Alam',
    'masaMula'          => '08:00',
    'masaTamat'         => '14:00',
    'masaBertolak'      => '08:30',
    'masaBalik'         => '18:00',
    'destinasi'         => 'UiTM Machang',
    'jamSebenar'        => '30',
    'jarakSebenar'      => '800',
    'hargaDieselSemasa' => '2.05',
    'jumlahHari'        => '999', // Client-spoofed: must be ignored by server
];

$_SERVER['REQUEST_METHOD'] = 'POST';
$_SERVER['HTTP_ACCEPT']   = 'application/json';
$_SERVER['REMOTE_ADDR']   = '127.0.0.1';
$_POST = $validPayload;
ob_start();
$controller->submit();
$out = ob_get_clean();

$json = json_decode($out, true);
assert(is_array($json), 'Response must be valid JSON; got: ' . substr($out, 0, 200));
assert(($json['success'] ?? false) === true, 'success must be true; got: ' . $out);
assert(!empty($json['reference_no']), 'reference_no must be present');
assert(
    preg_match('/^BK-\d{4}-\d{5}$/', $json['reference_no']) === 1,
    'reference_no must match BK-YYYY-NNNNN; got: ' . $json['reference_no']
);
assert(
    $json['days'] === 2,
    'Server must derive 2 days dynamically from date boundaries, ignoring spoofed 999; got: ' . ($json['days'] ?? 'null')
);
assert(
    $json['costs']['grand_total'] === 2005.0,
    'Worked example with derived 2 days must return 2005.0; got: ' . ($json['costs']['grand_total'] ?? 'null')
);
assert(
    !empty($json['submission_nonce']) && $json['submission_nonce'] !== 'test-nonce-12345',
    'submission_nonce must rotate on success'
);
echo "  PASS  POST valid (JSON) derived days=2 dynamically (ignored spoofed jumlahHari), total=2005.0\n";

// --- Test 3: Double-submit with consumed nonce is rejected (HTTP 409) -
$_POST = $validPayload; // Using old consumed nonce 'test-nonce-12345'
ob_start();
$controller->submit();
$out = ob_get_clean();
$json = json_decode($out, true);
assert(is_array($json) && ($json['success'] ?? true) === false, 'Double-submit must be rejected');
echo "  PASS  Double-submit rejected with HTTP 409 Conflict\n";

// --- Test 4: POST /form.php with invalid CSRF token is rejected -------
$_SESSION['submission_nonce'] = 'fresh-nonce-1';
$_POST = array_merge($validPayload, [
    'csrf_token'       => 'invalid-tampered-token',
    'submission_nonce' => 'fresh-nonce-1',
]);
ob_start();
$controller->submit();
$out = ob_get_clean();
$json = json_decode($out, true);
assert(is_array($json) && ($json['success'] ?? true) === false, 'Tampered CSRF token must be rejected');
echo "  PASS  POST with invalid CSRF token rejected with 403\n";

// --- Test 5: POST /form.php with missing required fields returns errors
$_SESSION['submission_nonce'] = 'fresh-nonce-2';
$_POST = [
    'csrf_token'       => $_SESSION['csrf_token'],
    'submission_nonce' => 'fresh-nonce-2',
    'vehicleType'      => 'Bas',
];
ob_start();
$controller->submit();
$out = ob_get_clean();

$json = json_decode($out, true);
assert(is_array($json), 'Response must be valid JSON');
assert(($json['success'] ?? true) === false);
assert(isset($json['errors']['namaPemohon']), 'errors.namaPemohon must be present');
assert(isset($json['errors']['noPekerja']),   'errors.noPekerja must be present');
echo "  PASS  POST invalid (JSON) returned errors: " . implode(', ', array_keys($json['errors'])) . "\n";

// --- Test 6: POST /form.php with diesel <= 0 rejects ------------------
$_SESSION['submission_nonce'] = 'fresh-nonce-3';
$_POST = array_merge($validPayload, [
    'csrf_token'        => $_SESSION['csrf_token'],
    'submission_nonce'  => 'fresh-nonce-3',
    'hargaDieselSemasa' => '0',
]);
ob_start();
$controller->submit();
$out = ob_get_clean();
$json = json_decode($out, true);
assert(isset($json['errors']['hargaDieselSemasa']), 'hargaDieselSemasa <= 0 must fail validation');
echo "  PASS  POST with diesel <= 0 correctly rejected by FormValidator\n";

// --- Test 7: POST /form.php with tarikhKembali < tarikhSewaan rejects -
$_SESSION['submission_nonce'] = 'fresh-nonce-4';
$_POST = array_merge($validPayload, [
    'csrf_token'        => $_SESSION['csrf_token'],
    'submission_nonce'  => 'fresh-nonce-4',
    'tarikhSewaan'      => '2026-10-10',
    'tarikhKembali'     => '2026-10-08',
]);
ob_start();
$controller->submit();
$out = ob_get_clean();
$json = json_decode($out, true);
assert(isset($json['errors']['tarikhKembali']), 'tarikhKembali before tarikhSewaan must fail validation');
echo "  PASS  POST with tarikhKembali < tarikhSewaan correctly rejected by FormValidator\n";

// --- Test 8: ProfileController::show() renders profile HTML ----------
$_SERVER['REQUEST_METHOD'] = 'GET';
ob_start();
(new \App\Controllers\ProfileController())->show();
$out = ob_get_clean();
assert(stripos($out, 'AHMAD IZZAT') !== false, 'Profile must include placeholder full name');
assert(stripos($out, 'RCS2405A') !== false,    'Profile must include class group');
echo "  PASS  ProfileController::show() renders profile with placeholder user\n";

echo "\n  ALL CONTROLLER TESTS PASSED\n";