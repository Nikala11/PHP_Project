<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'apanel');

// სესიის შემოწმება, რომ Notice შეცდომა არ ამოაგდოს
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
