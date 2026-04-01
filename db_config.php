<?php
/**
 * db_config.php
 * Database connection settings.
 * ──────────────────────────────────────
 * Change these values to match your
 * XAMPP / WAMP MySQL setup.
 */

// ── Database credentials ──
define('DB_HOST',     'localhost');    // usually 'localhost' in XAMPP
define('DB_USER',     'root');         // default XAMPP MySQL username
define('DB_PASSWORD', '');             // default XAMPP MySQL password (empty)
define('DB_NAME',     'edupulse_db'); // our database name

/**
 * createConnection()
 * Opens a MySQLi connection and returns it.
 * Stops the script with an error if connection fails.
 */
function createConnection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);

    // Check for connection error
    if ($conn->connect_error) {
        // In production you'd log this; for beginners we show the error
        die(json_encode([
            'success' => false,
            'message' => 'Database connection failed: ' . $conn->connect_error
        ]));
    }

    // Set character encoding to UTF-8 (supports all languages)
    $conn->set_charset('utf8mb4');

    return $conn;
}
?>
