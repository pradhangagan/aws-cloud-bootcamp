<?php
require __DIR__ . '/config.php';

// Read EC2 instance metadata (IMDSv2). Returns null when not running on EC2.
function ec2_meta($path) {
    static $token = false;
    if ($token === false) {
        $ctx = stream_context_create(['http' => [
            'method' => 'PUT', 'timeout' => 1,
            'header' => "X-aws-ec2-metadata-token-ttl-seconds: 300\r\n"]]);
        $token = @file_get_contents('http://169.254.169.254/latest/api/token', false, $ctx);
    }
    if (!$token) return null;
    $ctx = stream_context_create(['http' => [
        'timeout' => 1, 'header' => "X-aws-ec2-metadata-token: $token\r\n"]]);
    $v = @file_get_contents("http://169.254.169.254/latest/meta-data/$path", false, $ctx);
    return $v === false ? null : $v;
}

function db_connect() {
    global $DB_HOST, $DB_USER, $DB_PASS, $DB_NAME;
    return db_connect_to($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
}

// Local database: plain connection. Remote database (Amazon RDS): encrypted (TLS),
// which RDS for MySQL 8.4 requires by default. (Lab shortcut: the server certificate
// is not verified. In production, verify it with the RDS CA bundle.)
function db_connect_to($host, $user, $pass, $name = null) {
    mysqli_report(MYSQLI_REPORT_OFF);
    $db = mysqli_init();
    $db->options(MYSQLI_OPT_CONNECT_TIMEOUT, 5);
    $flags = 0;
    if (!in_array($host, ['localhost', '127.0.0.1'], true)) {
        $db->ssl_set(null, null, null, null, null);
        $flags = MYSQLI_CLIENT_SSL | MYSQLI_CLIENT_SSL_DONT_VERIFY_SERVER_CERT;
    }
    if (!@$db->real_connect($host, $user, $pass, $name, 3306, null, $flags)) {
        return [null, mysqli_connect_error() ?: 'unknown error'];
    }
    $db->set_charset('utf8mb4');
    return [$db, null];
}

function is_monolith() {
    global $DB_HOST;
    return in_array($DB_HOST, ['localhost', '127.0.0.1'], true);
}

function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

// Work with or without the mbstring extension (handles non-English names)
function strlen8($s) { return function_exists('mb_strlen') ? mb_strlen($s) : preg_match_all('/./us', $s); }
function initial($s) {
    preg_match('/./us', $s, $m);
    $c = $m[0] ?? '?';
    return function_exists('mb_strtoupper') ? mb_strtoupper($c) : strtoupper($c);
}
