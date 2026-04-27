<?php
require __DIR__ . "/db.php";

$message = "";
$type = "ok";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $empId = (int)($_POST['emp_id'] ?? 0);
  if ($empId <= 0) {
    $message = "Error: provide a valid emp_id.";
    $type = "err";
  } else {
    $stmt = $conn->prepare("DELETE FROM employees WHERE emp_id = ?");
    if (!$stmt) {
      $message = "Error: prepare() failed.";
      $type = "err";
    } else {
      $stmt->bind_param("i", $empId);
      if ($stmt->execute()) {
        $message = "Deleted " . $stmt->affected_rows . " row(s). ID " . $empId . " removed.";
        $type = ($stmt->affected_rows === 1) ? "ok" : "warn";
      } else {
        $message = "Error: " . $stmt->error;
        $type = "err";
      }
      $stmt->close();
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>DELETE — Employees</title>
  <link rel="stylesheet" href="css/style.css" />
</head>
<body>
  <div class="wrap">
    <div class="topbar">
      <div>
        <h1 class="title">DELETE (Targeted by emp_id)</h1>
        <p class="subtitle">Never run DELETE without a WHERE clause.</p>
      </div>
      <nav class="nav" aria-label="CW-06 navigation">
        <a href="index.php">Home</a>
        <a href="read_employees.php">READ</a>
        <a href="create_employee.php">CREATE</a>
        <a href="update_employee.php">UPDATE</a>
      </nav>
    </div>

    <section class="card">
      <form method="post">
        <div class="grid">
          <div class="field">
            <label for="emp_id">Employee ID to delete</label>
            <input id="emp_id" name="emp_id" type="number" min="1" required />
          </div>
        </div>
        <div class="actions">
          <button class="btn" type="submit">Delete</button>
          <a class="btn secondary" href="read_employees.php">View records</a>
        </div>
      </form>

      <?php if ($message !== ''): ?>
        <div class="msg <?= htmlspecialchars($type) ?>"><?= htmlspecialchars($message) ?></div>
      <?php endif; ?>
    </section>
  </div>
</body>
</html>

