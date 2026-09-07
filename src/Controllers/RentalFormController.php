<?php
// src/Controllers/RentalFormController.php
// Handles GET (render form) and POST (process submission) for /form.php.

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

    /** GET /form.php — render the rental form view. */
    public function show(): void
    {
        // TODO: require __DIR__ . '/../Views/rental-form.php';
        echo '<!-- Rental form view placeholder -->';
    }

    /** POST /form.php — process submission. */
    public function submit(): void
    {
        $data = $_POST;

        $validation = $this->validator->validate($data);
        if (!$validation['valid']) {
            // TODO: respond with 422 + errors (JSON if requested, else re-render view)
            return;
        }

        // TODO: build $costs via calculator, persist via model, return success
    }
}