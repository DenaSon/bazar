<?php

return [
    // Comma-separated addresses/CIDRs of trusted ingress proxies; no wildcard by default.
    'proxies' => env('TRUSTED_PROXIES'),
];
