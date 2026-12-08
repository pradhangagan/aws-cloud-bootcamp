<?php
require __DIR__ . '/lib.php';

[$db, $dbError] = db_connect();
$formError = '';

// Handle a new post (this is the "dynamic" part: code runs and writes to a database)
if ($db && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name'] ?? '');
    $team    = trim($_POST['team'] ?? '');
    $rating  = (int)($_POST['rating'] ?? 0);
    $message = trim($_POST['message'] ?? '');
    if ($name === '' || $team === '' || $message === '') {
        $formError = 'Please fill in your name, team and message.';
    } elseif ($rating < 1 || $rating > 5) {
        $formError = 'Rating must be between 1 and 5.';
    } elseif (strlen8($name) > 50 || strlen8($team) > 30 || strlen8($message) > 280) {
        $formError = 'Text is too long.';
    } else {
        $stmt = $db->prepare('INSERT INTO messages (name, team, rating, message) VALUES (?, ?, ?, ?)');
        $stmt->bind_param('ssis', $name, $team, $rating, $message);
        $stmt->execute();
        header('Location: ./?posted=1');
        exit;
    }
}

$messages = [];
$stats = ['total' => 0, 'avg' => null, 'teams' => 0];
$dbVersion = '-';
if ($db) {
    $res = $db->query('SELECT name, team, rating, message, created_at FROM messages ORDER BY id DESC LIMIT 50');
    if ($res) { $messages = $res->fetch_all(MYSQLI_ASSOC); }
    $row = $db->query('SELECT COUNT(*) t, AVG(rating) a, COUNT(DISTINCT team) k FROM messages');
    if ($row && ($r = $row->fetch_assoc())) {
        $stats = ['total' => (int)$r['t'], 'avg' => $r['a'], 'teams' => (int)$r['k']];
    }
    $v = $db->query('SELECT VERSION() v');
    if ($v) { $dbVersion = $v->fetch_assoc()['v']; }
}

$instanceId = ec2_meta('instance-id') ?? 'not on EC2';
$az         = ec2_meta('placement/availability-zone') ?? '-';
$privateIp  = ec2_meta('local-ipv4') ?? '-';
$monolith   = is_monolith();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Cloud Bootcamp Wall</title>
<style>:root{--navy:#232f3e;--orange:#ff9900;--bg:#f2f3f3;--card:#fff;--muted:#5f6b7a;--line:#e3e6e8}*{box-sizing:border-box}body{margin:0;font-family:system-ui,-apple-system,"Segoe UI",Roboto,sans-serif;background:var(--bg);color:#16191f}header{background:var(--navy);color:#fff;padding:20px 24px}header h1{margin:0;font-size:22px}header p{margin:4px 0 0;color:#c9d1d9;font-size:14px}main{max-width:980px;margin:0 auto;padding:20px 16px 48px}.banner{border-radius:10px;padding:14px 16px;margin-bottom:16px;font-weight:600}.banner small{display:block;font-weight:400;margin-top:4px}.mono{background:#fff4e5;border:1px solid #ffd59e;color:#7a4b00}.rds{background:#e9f7ef;border:1px solid #a7dfbe;color:#1e5b36}.err{background:#fdecea;border:1px solid #f5b5ae;color:#8a1c12}.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:10px;margin-bottom:18px}.stat{background:var(--card);border:1px solid var(--line);border-radius:10px;padding:12px}.stat .k{font-size:12px;color:var(--muted);text-transform:uppercase;letter-spacing:.04em}.stat .v{font-size:15px;font-weight:600;margin-top:4px;word-break:break-all}.cols{display:grid;grid-template-columns:340px 1fr;gap:18px;align-items:start}@media (max-width:760px){.cols{grid-template-columns:1fr}}.card{background:var(--card);border:1px solid var(--line);border-radius:10px;padding:16px}.card h2{margin:0 0 12px;font-size:17px}label{display:block;font-size:13px;color:var(--muted);margin:10px 0 4px}input,select,textarea{width:100%;padding:9px 10px;border:1px solid #c6cbd1;border-radius:6px;font:inherit}textarea{min-height:90px;resize:vertical}button{margin-top:12px;width:100%;background:var(--orange);color:#16191f;border:0;padding:11px;border-radius:6px;font-weight:700;cursor:pointer}.msg{display:flex;gap:12px;padding:12px 0;border-bottom:1px solid var(--line)}.msg:last-child{border-bottom:0}.avatar{flex:0 0 38px;height:38px;border-radius:50%;background:var(--navy);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700}.meta{font-size:12px;color:var(--muted)}.stars{color:var(--orange);letter-spacing:1px}.msg p{margin:6px 0 0;white-space:pre-wrap}.ok{color:#1e5b36;font-size:13px;margin-top:8px}.bad{color:#8a1c12;font-size:13px;margin-top:8px}footer{text-align:center;color:var(--muted);font-size:12px;margin-top:24px}code{background:#eef0f2;padding:1px 5px;border-radius:4px}</style>
</head>
<body>
<header>
  <h1>Cloud Bootcamp Wall</h1>
  <p>A dynamic website: every post is processed by code on EC2 and stored in a database.</p>
</header>
<main>

<?php if (!$db): ?>
  <div class="banner err">Cannot connect to the database at <code><?= h($DB_HOST) ?></code>
    <small><?= h($dbError) ?> &mdash; check config.php, the database status and the security group (port 3306).</small></div>
<?php elseif ($monolith): ?>
  <div class="banner mono">Architecture: MONOLITH &mdash; web server, app and database on this one EC2 instance
    <small>If this instance is terminated, the website AND all the messages are lost.</small></div>
<?php else: ?>
  <div class="banner rds">Architecture: EC2 + Amazon RDS &mdash; the database is managed by AWS
    <small>The app runs on EC2; the messages live in RDS with automated backups.</small></div>
<?php endif; ?>

<div class="grid">
  <div class="stat"><div class="k">EC2 instance</div><div class="v"><?= h($instanceId) ?></div></div>
  <div class="stat"><div class="k">Availability Zone</div><div class="v"><?= h($az) ?></div></div>
  <div class="stat"><div class="k">Private IP</div><div class="v"><?= h($privateIp) ?></div></div>
  <div class="stat"><div class="k">Database host</div><div class="v"><?= h($DB_HOST) ?></div></div>
  <div class="stat"><div class="k">Database engine</div><div class="v"><?= h($dbVersion) ?></div></div>
  <div class="stat"><div class="k">Posts / teams</div><div class="v"><?= $stats['total'] ?> / <?= $stats['teams'] ?></div></div>
  <div class="stat"><div class="k">Average rating</div><div class="v"><?= $stats['avg'] !== null ? number_format((float)$stats['avg'], 1) . ' / 5' : '-' ?></div></div>
</div>

<div class="cols">
  <div class="card">
    <h2>Leave a message</h2>
    <form method="post" action="./">
      <label for="name">Your name</label>
      <input id="name" name="name" maxlength="50" required>
      <label for="team">Your IAM user / team</label>
      <input id="team" name="team" maxlength="30" placeholder="e.g. student07" required>
      <label for="rating">How was the bootcamp?</label>
      <select id="rating" name="rating">
        <option value="5">5 - Excellent</option><option value="4">4 - Good</option>
        <option value="3">3 - Okay</option><option value="2">2 - Needs work</option>
        <option value="1">1 - Poor</option>
      </select>
      <label for="message">Message</label>
      <textarea id="message" name="message" maxlength="280" required placeholder="What did you learn today?"></textarea>
      <button type="submit" <?= $db ? '' : 'disabled' ?>>Post to the wall</button>
      <?php if ($formError): ?><div class="bad"><?= h($formError) ?></div><?php endif; ?>
      <?php if (isset($_GET['posted'])): ?><div class="ok">Saved to the database.</div><?php endif; ?>
    </form>
  </div>

  <div class="card">
    <h2>Latest messages</h2>
    <?php if (!$messages): ?>
      <p class="meta">No messages yet. Be the first!</p>
    <?php endif; ?>
    <?php foreach ($messages as $m): ?>
      <div class="msg">
        <div class="avatar"><?= h(initial($m['name'])) ?></div>
        <div>
          <strong><?= h($m['name']) ?></strong>
          <span class="meta">&middot; <?= h($m['team']) ?> &middot; <?= h($m['created_at']) ?></span>
          <div class="stars"><?= str_repeat('★', (int)$m['rating']) . str_repeat('☆', 5 - (int)$m['rating']) ?></div>
          <p><?= h($m['message']) ?></p>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<footer>AWS Cloud Bootcamp &middot; Day 3 &middot; Health check: <code>/health.php</code></footer>
</main>
</body>
</html>
