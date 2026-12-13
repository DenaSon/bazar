<?php

return [
    // Provisional catalog currencies only; payment support is a separate decision.
    'currencies' => array_values(array_intersect(
        ['AFN', 'USD'],
        array_map('trim', explode(',', (string) env('LISTING_CURRENCIES', 'AFN,USD')))
    )),
];
