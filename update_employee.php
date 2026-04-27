<?php
require __DIR__ . "/db.php";

$message = "";
$type = "ok";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $empId = (int)($_POST['emp_id'] ?? 0);
  $newSalary = (float)($_POST['salary'] ?? 0);
  $newJob = trim($_POST['job_name'] ?? '');

  if ($empId <= 0 || $newSalary <= 0 || $newJob === '') {
    $message = "Error: provide a valid emp_id, salary, and job title.";
    $type = "err";
  } else {
    $stmt = $conn->prepare(
      "UPDATE employees
       SET salary = ?, job_name = ?
       WHERE emp_id = ?"
    );

    if (!$stmt) {
      $message = "Error: prepare() failed.";
      $type = "err";
    } else {
      $stmt->bind_param("dsi", $newSalary, $newJob, $empId);
      if ($stmt->execute()) {
        $message = "Updated " . $stmt->affected_rows . " row(s). Employee ID " . $empId . " updated.";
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
  <title>UPDATE — Employees</title>
  <link rel="stylesheet" href="css/style.css" />
</head>
<body>
  <div class="wrap">
    <div class="topbar">
      <div>
        <h1 class="title">UPDATE (Targeted by emp_id)</h1>
        <p class="subtitle">Always use <code>WHERE emp_id = ?</code> and verify <code>affected_rows = 1</code>.</p>
      </div>
      <nav class="nav" aria-label="CW-06 navigation">
        <a href="index.php">Home</a>
        <a href="read_employees.php">READ</a>
        <a href="create_employee.php">CREATE</a>
        <a href="delete_employee.php">DELETE</a>
      </nav>
    </div>

    <section class="card">
      <form method="post">
        <div class="grid">
          <div class="field">
            <label for="emp_id">Employee ID</label>
            <input id="emp_id" name="emp_id" type="number" min="1" required />
          </div>
          <div class="field">
            <label for="salary">New Salary</label>
            <input id="salary" name="salary" type="number" step="0.01" min="0" required />
          </div>
          <div class="field">
            <label for="job_name">New Job Title</label>
            <input id="job_name" name="job_name" required />
          </div>
        </div>

        <div class="actions">
          <button class="btn" type="submit">Update</button>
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

