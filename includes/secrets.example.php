<?php
/**
 * Copy to secrets.php (same directory) and fill in real values.
 * secrets.php is gitignored. Do not commit it.
 *
 * Environment variables with the same names override these values.
 * On the Hostinger server, create secrets.php next to this file
 * after deploy. PHP can read it; .htaccess blocks HTTP access to it.
 */
return [
    'DB_HOST' => 'localhost',
    'DB_NAME' => 'your_database_name',
    'DB_USER' => 'your_database_user',
    'DB_PASS' => '',

    // Twelve Data (gold), OilPriceAPI, OpenWeatherMap
    'TWELVE_API_KEY' => '',
    'OIL_API_KEY' => '',
    'WEATHER_API_KEY' => '',

    // Full URL, including the .json path, for the one-time migration script
    'FIREBASE_DB_URL' => '',
];
