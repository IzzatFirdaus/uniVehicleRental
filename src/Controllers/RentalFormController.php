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
        $flash = $_SESSION['flash_submission'] ?? null;
        unset($_SESSION['flash_submission']);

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

        // Ensure session is started for security checks.
        if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
            session_start([
                'cookie_httponly' => true,
                'cookie_samesite' => 'Lax',
            ]);
        }

        // Validate CSRF token.
        if (session_status() === PHP_SESSION_ACTIVE) {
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

            // Check submission idempotency token (nonce) to prevent duplicate submissions.
            $submittedNonce = $data['submission_nonce'] ?? '';
            $sessionNonce   = $_SESSION['submission_nonce'] ?? '';
            if (
                !is_string($submittedNonce)
                || $submittedNonce === ''
                || !is_string($sessionNonce)
                || $sessionNonce === ''
                || !hash_equals($sessionNonce, $submittedNonce)
            ) {
                if ($wantsJson) {
                    $this->respondJson(409, [
                        'success' => false,
                        'error'   => 'Permohonan ini telah dihantar atau token tidak sah. Sila muat semula halaman untuk menghantar borang baharu.',
                    ]);
                    return;
                }
                if (!headers_sent()) {
                    http_response_code(409);
                }
                echo '<div class="alert alert-warning" role="alert">'
                    . 'Permohonan ini telah diproses sebelum ini. Sila muat semula halaman untuk menghantar borang baharu.'
                    . '</div>';
                return;
            }
        }

        $validation = $this->validator->validate($data);
        if (!$validation['valid']) {
            $this->respondValidationFailure($validation['errors'], $wantsJson, $data);
            return;
        }

        // Derive duration dynamically from rental date boundaries (server-authoritative).
        // Remove trust from client-supplied $_POST['jumlahHari'].
        $days = $this->deriveRentalDays(
            (string) ($data['tarikhSewaan'] ?? ''),
            (string) ($data['tarikhKembali'] ?? '')
        );

        $hours     = isset($data['jamSebenar']) && $data['jamSebenar'] !== '' ? (float) $data['jamSebenar'] : 0.0;
        $km        = isset($data['jarakSebenar']) && $data['jarakSebenar'] !== '' ? (float) $data['jarakSebenar'] : 0.0;
        $fuelPrice = isset($data['hargaDieselSemasa']) && $data['hargaDieselSemasa'] !== '' ? (float) $data['hargaDieselSemasa'] : 0.0;

        $costs = $this->calculator->calculate($hours, $km, $fuelPrice, $days);

        // Record the derived days in the data array for persistence.
        $data['jumlahHari'] = $days;

        // Stamp the IP from server side (never trust client-supplied value).
        $data['ip_address'] = $_SERVER['REMOTE_ADDR'] ?? null;

        try {
            $referenceNo = $this->model->create(array_merge($data, $costs));
        } catch (\Throwable $e) {
            $this->respondServerError($wantsJson, $e);
            return;
        }

        // Invalidate used submission nonce and rotate tokens.
        if (session_status() === PHP_SESSION_ACTIVE) {
            $_SESSION['csrf_token']       = bin2hex(random_bytes(32));
            $_SESSION['submission_nonce'] = bin2hex(random_bytes(16));
        }

        if ($wantsJson) {
            $this->respondJson(200, [
                'success'          => true,
                'reference_no'     => $referenceNo,
                'costs'            => $costs,
                'days'             => $days,
                'csrf_token'       => $_SESSION['csrf_token'] ?? null,
                'submission_nonce' => $_SESSION['submission_nonce'] ?? null,
            ]);
            return;
        }

        // Post-Redirect-Get (PRG) pattern for standard HTML requests.
        if (session_status() === PHP_SESSION_ACTIVE) {
            $_SESSION['flash_submission'] = [
                'reference_no' => $referenceNo,
                'costs'        => $costs,
            ];
        }

        if (!headers_sent()) {
            header('Location: form.php?submitted=1', true, 303);
            exit;
        }

        $this->show($data, []);
        echo '<div class="alert alert-success" role="status">'
            . 'Permohonan anda telah dihantar. No. Rujukan: '
            . htmlspecialchars($referenceNo, ENT_QUOTES, 'UTF-8')
            . '</div>';
    }

    /**
     * Derive rental duration dynamically in whole days from start and optional return dates.
     */
    private function deriveRentalDays(string $startDateStr, string $endDateStr): int
    {
        $startDate = \DateTime::createFromFormat('Y-m-d', $startDateStr);
        if ($startDate === false) {
            return 1;
        }

        if ($endDateStr === '') {
            return 1;
        }

        $endDate = \DateTime::createFromFormat('Y-m-d', $endDateStr);
        if ($endDate === false || $endDate < $startDate) {
            return 1;
        }

        $diff = $startDate->diff($endDate);
        return ((int) $diff->days) + 1;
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

    private function respondServerError(bool $wantsJson, \Throwable|string $exceptionOrMessage): void
    {
        if ($exceptionOrMessage instanceof \Throwable) {
            error_log(sprintf(
                '[RentalFormController] Submission failure: %s in %s:%d' . PHP_EOL . 'Trace: %s',
                $exceptionOrMessage->getMessage(),
                $exceptionOrMessage->getFile(),
                $exceptionOrMessage->getLine(),
                $exceptionOrMessage->getTraceAsString()
            ));
        } else {
            error_log('[RentalFormController] Submission failure: ' . $exceptionOrMessage);
        }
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