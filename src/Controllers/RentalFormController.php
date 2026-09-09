<?php
// src/Controllers/RentalFormController.php
// Handles GET (render form) and POST (process submission) for /form.php.
// Supports both HTML page responses (default) and JSON for AJAX via:
//   1. Accept: application/json header
//   2. ?format=json query parameter
//   3. X-Requested-With: XMLHttpRequest header

declare(strict_types=1);

namespace App\Controllers;

use App\Models\RentalForm;
use App\Services\FormValidator;
use App\Services\RentalCostCalculator;

final class RentalFormController
{
    private RentalForm $model;
    private FormValidator $validator;
    private RentalCostCalculator $calculator;

    public function __construct()
    {
        $this->model      = new RentalForm();
        $this->validator  = new FormValidator();
        $this->calculator = new RentalCostCalculator();
    }

    /**
     * GET /form.php — render the rental form view.
     */
    public function show(array $data = [], array $errors = []): void
    {
        $title = 'Borang Sewaan Kenderaan UiTM';
        require __DIR__ . '/../Views/partials/header.php';
        require __DIR__ . '/../Views/rental-form.php';
        require __DIR__ . '/../Views/partials/footer.php';
    }

    /**
     * POST /form.php — process submission.
     */
    public function submit(): void
    {
        $data      = $_POST;
        $wantsJson = $this->clientWantsJson();

        // Validate CSRF token when session is active or available.
        if (session_status() === PHP_SESSION_ACTIVE || session_status() === PHP_SESSION_NONE) {
            if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
                session_start([
                    'cookie_httponly' => true,
                    'cookie_samesite' => 'Lax',
                ]);
            }
            $submittedToken = $data['csrf_token'] ?? '';
            $sessionToken   = $_SESSION['csrf_token'] ?? '';
            if (
                !is_string($submittedToken)
                || !is_string($sessionToken)
                || $sessionToken === ''
                || !hash_equals($sessionToken, $submittedToken)
            ) {
                if ($wantsJson) {
                    $this->respondJson(403, [
                        'success' => false,
                        'error'   => 'Sesi telah tamat atau token keselamatan tidak sah. Sila muat semula halaman.',
                    ]);
                    return;
                }
                if (!headers_sent()) {
                    http_response_code(403);
                }
                echo '<div class="alert alert-danger" role="alert">'
                    . 'Sesi telah tamat atau token keselamatan tidak sah. Sila muat semula halaman.'
                    . '</div>';
                return;
            }
        }

        $validation = $this->validator->validate($data);
        if (!$validation['valid']) {
            $this->respondValidationFailure($validation['errors'], $wantsJson, $data);
            return;
        }

        // Compute costs server-side. Officer fields (jarak, harga, etc.) may
        // be null at submission time; default to 0 so the cost engine runs
        // and produces a non-null cost preview for the applicant.
        $hours     = isset($data['jamSebenar']) && $data['jamSebenar'] !== '' ? (float) $data['jamSebenar'] : 0.0;
        $km        = isset($data['jarakSebenar']) && $data['jarakSebenar'] !== '' ? (float) $data['jarakSebenar'] : 0.0;
        $fuelPrice = isset($data['hargaDieselSemasa']) && $data['hargaDieselSemasa'] !== '' ? (float) $data['hargaDieselSemasa'] : 0.0;
        $days      = isset($data['jumlahHari']) && $data['jumlahHari'] !== '' ? max(1, (int) $data['jumlahHari']) : 1;

        $costs = $this->calculator->calculate($hours, $km, $fuelPrice, $days);

        // Stamp the IP from server side (never trust client-supplied value).
        $data['ip_address'] = $_SERVER['REMOTE_ADDR'] ?? null;

        try {
            $referenceNo = $this->model->create(array_merge($data, $costs));
        } catch (\Throwable $e) {
            $this->respondServerError($wantsJson, $e->getMessage());
            return;
        }

        // Rotate CSRF token after successful submission to prevent replay attacks.
        if (session_status() === PHP_SESSION_ACTIVE) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        if ($wantsJson) {
            $this->respondJson(200, [
                'success'      => true,
                'reference_no' => $referenceNo,
                'costs'        => $costs,
                'csrf_token'   => $_SESSION['csrf_token'] ?? null,
            ]);
            return;
        }

        // HTML success page: redirect-friendly fallback would be a header
        // redirect to a "thank you" page; for MVP we re-render with a flash.
        $this->show($data, []);
        // Echo the success banner below the form for visual confirmation.
        echo '<div class="alert alert-success" role="status">'
            . 'Permohonan anda telah dihantar. No. Rujukan: '
            . htmlspecialchars($referenceNo, ENT_QUOTES, 'UTF-8')
            . '</div>';
    }

    /**
     * True if the client requested a JSON response.
     */
    private function clientWantsJson(): bool
    {
        if (($_GET['format'] ?? '') === 'json') {
            return true;
        }
        $accept = $_SERVER['HTTP_ACCEPT'] ?? '';
        if (stripos($accept, 'application/json') !== false) {
            return true;
        }
        if (($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest') {
            return true;
        }
        return false;
    }

    /**
     * @param array<string, string> $errors
     * @param array<string, mixed>  $data
     */
    private function respondValidationFailure(array $errors, bool $wantsJson, array $data): void
    {
        if ($wantsJson) {
            $this->respondJson(422, [
                'success' => false,
                'errors'  => $errors,
            ]);
            return;
        }
        // Render the form again with errors and previously entered values.
        $this->show($data, $errors);
    }

    private function respondServerError(bool $wantsJson, string $debugMessage): void
    {
        error_log('[RentalFormController] Submission failure: ' . $debugMessage);
        if ($wantsJson) {
            $this->respondJson(500, [
                'success' => false,
                'error'   => 'Sistem sedang sibuk. Sila cuba sebentar lagi.',
            ]);
            return;
        }
        if (!headers_sent()) {
            http_response_code(500);
        }
        echo '<div class="alert alert-danger" role="alert">'
             . 'Sistem sedang sibuk. Sila cuba sebentar lagi.'
             . '</div>';
    }

    /**
     * @param array<string, mixed> $payload
     */
    private function respondJson(int $status, array $payload): void
    {
        if (!headers_sent()) {
            http_response_code($status);
            header('Content-Type: application/json; charset=utf-8');
        }
        echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    }
}