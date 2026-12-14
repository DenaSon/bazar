<?php

return [
    'max_images' => max(1, min(10, (int) env('LISTING_MAX_IMAGES', 6))),
    'max_image_kb' => max(1, min(10240, (int) env('LISTING_MAX_IMAGE_KB', 5120))),

    // Publication stays disabled until free categories and duration are explicitly configured.
    'free_publication_categories' => array_values(array_filter(
        array_map('trim', explode(',', (string) env('LISTING_FREE_PUBLICATION_CATEGORY_IDS', ''))),
        fn (string $id): bool => ctype_digit($id) && (int) $id > 0
    )),
    'publication_days' => (int) env('LISTING_PUBLICATION_DAYS', 0),

    // Provisional catalog currencies only; payment support is a separate decision.
    'currencies' => array_values(array_intersect(
        ['AFN', 'USD'],
        array_map('trim', explode(',', (string) env('LISTING_CURRENCIES', 'AFN,USD')))
    )),
];
