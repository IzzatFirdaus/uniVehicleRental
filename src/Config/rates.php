<?php
// src/Config/rates.php
// Single source of truth for UiTM official rental rates.
// MUST stay in sync with public/assets/js/cost-calculator.js.

declare(strict_types=1);

const HOURLY_RENTAL_RATE            = 50.00;
const MAINTENANCE_BASE              = 200.00;
const MAINTENANCE_DAY_2_TO_4        = 100.00;
const MAINTENANCE_DAY_5_PLUS        = 50.00;
const FUEL_CONSUMPTION_KM_PER_LITRE = 8;

const BANK_NAME          = 'Bank Islam';
const BANK_ACCOUNT_NUMBER = '1217701000549322';

return [
    'hourly_rate'        => HOURLY_RENTAL_RATE,
    'maintenance_base'   => MAINTENANCE_BASE,
    'maintenance_d2_4'   => MAINTENANCE_DAY_2_TO_4,
    'maintenance_d5plus' => MAINTENANCE_DAY_5_PLUS,
    'fuel_km_per_litre'  => FUEL_CONSUMPTION_KM_PER_LITRE,
    'bank_name'          => BANK_NAME,
    'bank_account'       => BANK_ACCOUNT_NUMBER,
];