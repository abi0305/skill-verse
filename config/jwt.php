<?php
/**
 * JWT configuration
 *
 * Returns an array with JWT secret, issuer, audience and expiration.
 */
return [
    // 256‑bit secret (hex encoded). Keep this file private.
    'secret'   => 'd4b9e3a7c2f5d8e1a6b3c9f2d7e4a5b8c1d0e9f6a2b4c7d8e1f3a5b6c9d0e2f4',
    // Issuer identifier (your domain)
    'issuer'   => 'http://localhost',
    // Audience identifier (usually same as issuer)
    'audience' => 'http://localhost',
    // Token lifetime in seconds (e.g., 3600 = 1 hour)
    'expire'   => 3600,
];
?>
