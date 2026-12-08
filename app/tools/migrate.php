<?php
// Called by migrate-to-rds.sh: copies data to RDS (over TLS) and points the app at it.
$appDir = getenv('APP_DIR');
require "$appDir/lib.php";                     // also loads the CURRENT (local) config.php
$local = [$DB_HOST, $DB_USER, $DB_PASS, $DB_NAME];
$rdsHost = getenv('RDS_HOST'); $rdsUser = getenv('RDS_USER'); $rdsPass = getenv('RDS_PASS');
$dbName  = 'bootcamp';

echo "1/4 Testing connection to RDS (encrypted)...\n";
[$rds, $err] = db_connect_to($rdsHost, $rdsUser, $rdsPass);
if (!$rds) {
    fwrite(STDERR, "ERROR: $err\nCheck: endpoint spelling, username/password, RDS status = Available,\n"
        . "and that the RDS security group allows MySQL/Aurora (3306) from this EC2's security group.\n");
    exit(1);
}
echo "    Connected to " . $rds->query('SELECT VERSION() v')->fetch_assoc()['v'] . "\n";

echo "2/4 Creating database '$dbName' and table on RDS...\n";
$rds->query("CREATE DATABASE IF NOT EXISTS `$dbName`");
$rds->select_db($dbName);
if (!$rds->query(file_get_contents(getenv('SCHEMA')))) { fwrite(STDERR, "ERROR: " . $rds->error . "\n"); exit(1); }

if (getenv('COPY') === 'yes') {
    echo "3/4 Copying messages from the local database...\n";
    [$src, $e2] = db_connect_to(...$local);
    if (!$src) {
        echo "    Local database not reachable ($e2) - skipping copy.\n";
    } else {
        $rows = $src->query('SELECT name, team, rating, message, created_at FROM messages ORDER BY id')->fetch_all(MYSQLI_ASSOC);
        $ins = $rds->prepare('INSERT INTO messages (name, team, rating, message, created_at) VALUES (?, ?, ?, ?, ?)');
        foreach ($rows as $r) {
            $ins->bind_param('ssiss', $r['name'], $r['team'], $r['rating'], $r['message'], $r['created_at']);
            $ins->execute();
        }
        echo "    Copied " . count($rows) . " messages.\n";
    }
} else {
    echo "3/4 Skipping copy (RDS starts empty).\n";
}

echo "4/4 Pointing the app at RDS (old settings saved as config.php.local)...\n";
copy("$appDir/config.php", "$appDir/config.php.local");
file_put_contents("$appDir/config.php",
    "<?php\n// Now using Amazon RDS. Previous local settings: config.php.local\n"
    . '$DB_HOST = ' . var_export($rdsHost, true) . ";\n"
    . '$DB_USER = ' . var_export($rdsUser, true) . ";\n"
    . '$DB_PASS = ' . var_export($rdsPass, true) . ";\n"
    . '$DB_NAME = ' . var_export($dbName, true) . ";\n");
