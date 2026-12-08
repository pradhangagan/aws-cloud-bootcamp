<?php
// Health check: returns 200 if the app can reach its database, 500 if not.
// (A load balancer would call this URL - preview of what comes next.)
require __DIR__ . '/lib.php';
header('Content-Type: application/json');
[$db, $err] = db_connect();
http_response_code($db ? 200 : 500);
echo json_encode([
    'status'       => $db ? 'ok' : 'db_error',
    'instance_id'  => ec2_meta('instance-id') ?? 'not-on-ec2',
    'architecture' => is_monolith() ? 'monolith' : 'ec2+rds',
    'db_host'      => $GLOBALS['DB_HOST'],
], JSON_PRETTY_PRINT);
