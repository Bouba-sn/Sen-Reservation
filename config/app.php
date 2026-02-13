<?php
/**
 * Configuration générale de l'application
 */

return [
    'name'       => 'Sen Reservation',
    'url'        => '', // Vide = auto-détection (Laragon, XAMPP, etc.)
    'debug'      => true,
    'timezone'   => 'Africa/Dakar',
    'csrf_token' => 'csrf_token',
    'session_name' => 'sen_reservation_session',
    'upload_path' => __DIR__ . '/../public/uploads/',
    'upload_max_size' => 2 * 1024 * 1024, // 2 Mo
    'allowed_extensions' => ['jpg', 'jpeg', 'png', 'gif', 'webp'],
];
