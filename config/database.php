<?php
$host = 'localhost';
$user = 'root'; // default xampp/laragon
$pass = '';
$dbname = 'db_monitoring_pkl';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}

if (!function_exists('getBaseUrl')) {
    function getBaseUrl() {
        // Virtual host / document root check
        $docRoot = isset($_SERVER['DOCUMENT_ROOT']) ? rtrim(str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'])), '/') : '';
        $appRoot = rtrim(str_replace('\\', '/', realpath(dirname(__DIR__))), '/');

        if ($docRoot && $appRoot) {
            if ($docRoot === $appRoot) {
                return '';
            }
            if (strpos($appRoot, $docRoot) === 0) {
                $sub = trim(substr($appRoot, strlen($docRoot)), '/');
                return $sub ? '/' . $sub : '';
            }
        }

        // Check if script is under /rendi
        $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
        if (strpos($scriptName, '/rendi') === 0) {
            return '/rendi';
        }

        return '';
    }
}
$base_url = getBaseUrl();
?>
