<?php

return [
    'enabled'         => (bool) env('TIARA_URGENT_INVOICE_ENABLED', false),
    'preview_enabled' => (bool) env('TIARA_INVOICE_PREVIEW_ENABLED', false),
    // Enable only after the company confirms that Phase 1 is appropriate and reviews the output.
    'phase_one_reviewed' => (bool) env('TIARA_INVOICE_PHASE_ONE_REVIEWED', false),

    'timezone' => 'Asia/Riyadh',

    'currency' => 'SAR',

    'bank' => [
        'name'           => env('TIARA_INVOICE_BANK_NAME'),
        'beneficiary'    => env('TIARA_INVOICE_BANK_BENEFICIARY'),
        'iban'           => env('TIARA_INVOICE_BANK_IBAN'),
        'account_number' => env('TIARA_INVOICE_BANK_ACCOUNT_NUMBER'),
    ],

    'seller' => [
        'legal_name_ar' => env('TIARA_INVOICE_LEGAL_NAME_AR'),
        'legal_name_en' => env('TIARA_INVOICE_LEGAL_NAME_EN'),

        'vat_number' => env('TIARA_INVOICE_VAT_NUMBER'),
        'cr_number'  => env('TIARA_INVOICE_CR_NUMBER'),

        'street'            => env('TIARA_INVOICE_STREET'),
        'building'          => env('TIARA_INVOICE_BUILDING'),
        'district'          => env('TIARA_INVOICE_DISTRICT'),
        'city'              => env('TIARA_INVOICE_CITY'),
        'postal_code'       => env('TIARA_INVOICE_POSTAL_CODE'),
        'additional_number' => env('TIARA_INVOICE_ADDITIONAL_NUMBER'),
        'country_code'      => 'SA',

        'address_ar' => env('TIARA_INVOICE_ADDRESS_AR'),
        'address_en' => env('TIARA_INVOICE_ADDRESS_EN'),
    ],
];
