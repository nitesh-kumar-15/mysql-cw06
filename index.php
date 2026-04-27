<?php
$dbStatus = [
  'ok' => false,
  'db' => null,
  'server' => null,
  'employees_table' => null,
  'row_count' => null,
  'error' => null,
];

try {
  require __DIR__ . "/db.php";
  $dbStatus['ok'] = true;
  $dbStatus['db'] = $db ?? null;
  $dbStatus['server'] = $conn->server_info ?? null;

  $tbl = $conn->query("SHOW TABLES LIKE 'employees'");
  if ($tbl) {
    $dbStatus['employees_table'] = ($tbl->num_rows > 0);
    $tbl->free();
  }

  if ($dbStatus['employees_table']) {
    $cnt = $conn->query("SELECT COUNT(*) AS c FROM employees");
    if ($cnt) {
      $row = $cnt->fetch_assoc();
      $dbStatus['row_count'] = isset($row['c']) ? (int)$row['c'] : null;
      $cnt->free();
    }
  }

  $conn->close();
} catch (Throwable $e) {
  $dbStatus['ok'] = false;
  $dbStatus['error'] = $e->getMessage();
}

$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'codd.cs.gsu.edu';
$dir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
$baseUrl = $scheme . '://' . $host . ($dir ? $dir : '');

$pages = [
  'Connection Test' => 'test_conn.php',
  'Employee Demo Form (Required)' => 'employee_demo.php',
  'CREATE (Insert)' => 'create_employee.php',
  'READ (Table)' => 'read_employees.php',
  'UPDATE (Targeted)' => 'update_employee.php',
  'DELETE (Targeted)' => 'delete_employee.php',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CW-06 — PHP + MySQL</title>
  <link rel="stylesheet" href="css/style.css" />
</head>
<body>
  <div class="wrap">
    <div class="topbar">
      <div>
        <h1 class="title">CW-06 — PHP + MySQL (Employees)</h1>
        <p class="subtitle">One-page dashboard to verify setup, CRUD, and the required professional form demo.</p>
      </div>
      <nav class="nav" aria-label="CW-06 navigation">
        <?php foreach ($pages as $label => $href): ?>
          <a href="<?= htmlspecialchars($href) ?>"><?= htmlspecialchars($label) ?></a>
        <?php endforeach; ?>
      </nav>
    </div>

    <section class="card">
      <p class="hint">
        This dashboard shows (1) whether PHP can connect to your database from this folder, and (2) whether the required <code>employees</code> table exists and has rows.
        Use the navigation pills to open each required page.
      </p>

      <h2 style="margin:.75rem 0 .25rem;">Live status (this page)</h2>
      <?php if ($dbStatus['ok']): ?>
        <div class="msg ok">
          DB connected. DB: <code><?= htmlspecialchars((string)($dbStatus['db'] ?? '')) ?></code>
          <?php if (!empty($dbStatus['server'])): ?> · Server: <?= htmlspecialchars((string)$dbStatus['server']) ?><?php endif; ?>
        </div>
      <?php else: ?>
        <div class="msg err">
          DB not connected from <code>index.php</code>.
          <?php if (!empty($dbStatus['error'])): ?> Error: <?= htmlspecialchars((string)$dbStatus['error']) ?><?php endif; ?>
        </div>
      <?php endif; ?>

      <?php if ($dbStatus['ok']): ?>
        <?php if ($dbStatus['employees_table'] === true): ?>
          <div class="msg ok">
            Table <code>employees</code> exists.
            <?php if ($dbStatus['row_count'] !== null): ?> Rows: <strong><?= (int)$dbStatus['row_count'] ?></strong><?php endif; ?>
          </div>
        <?php elseif ($dbStatus['employees_table'] === false): ?>
          <div class="msg warn">
            Table <code>employees</code> not found yet. Run the CREATE TABLE block from <code>sql-notes.txt</code> first.
          </div>
        <?php endif; ?>
      <?php endif; ?>

      <h2 style="margin:1rem 0 .25rem;">Step 4 checklist (quick)</h2>
      <ul class="hint" style="margin:.25rem 0 0; padding-left: 1.1rem; line-height:1.75;">
        <li>Open <strong>test_conn.php</strong> → prints “Connection successful”.</li>
        <li>Run SQL in <strong>sql-notes.txt</strong> → <code>employees</code> table exists + has rows.</li>
        <li>Use <strong>employee_demo.php</strong> (required) → submit form → see success/error message → click “View Records”.</li>
        <li><strong>read_employees.php</strong> shows sanitized HTML table.</li>
        <li><strong>update_employee.php</strong> and <strong>delete_employee.php</strong> target one row and show <code>affected_rows</code>.</li>
        <li>All links work from a fresh tab without editing the URL.</li>
      </ul>

      <h2 style="margin:1rem 0 .25rem;">Copy-ready URLs</h2>
      <div class="msg" style="margin-top:.5rem;">
        Base folder: <code><?= htmlspecialchars($baseUrl) ?>/</code>
        <div style="margin-top:.5rem; display:grid; gap:.35rem;">
          <?php foreach ($pages as $label => $href): ?>
            <div>
              <strong><?= htmlspecialchars($label) ?>:</strong>
              <code><?= htmlspecialchars($baseUrl . '/' . $href) ?></code>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
  </div>
</body>
</html>

