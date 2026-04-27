<?php
require __DIR__ . "/db.php";

$message = "";
$type = "ok";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['emp_name'] ?? '');
  $job = trim($_POST['job_name'] ?? '');
  $salary = (float)($_POST['salary'] ?? 0);
  $hire = $_POST['hire_date'] ?? '';
  $deptId = (int)($_POST['department_id'] ?? 0);
  $deptName = trim($_POST['department_name'] ?? '');

  if ($name === '' || $job === '' || $hire === '' || $deptName === '' || $salary <= 0 || $deptId <= 0) {
    $message = "Error: please provide valid values for every field.";
    $type = "err";
  } else {
    $stmt = $conn->prepare(
      "INSERT INTO employees (emp_name, job_name, salary, hire_date, department_id, department_name)
       VALUES (?, ?, ?, ?, ?, ?)"
    );
    if (!$stmt) {
      $message = "Error: prepare() failed.";
      $type = "err";
    } else {
      $stmt->bind_param("ssdsis", $name, $job, $salary, $hire, $deptId, $deptName);
      if ($stmt->execute()) {
        $message = "Success! Inserted ID: " . $stmt->insert_id;
        $type = "ok";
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
  <title>CREATE — Employees</title>
  <link rel="stylesheet" href="css/style.css" />
</head>
<body>
  <div class="wrap">
    <div class="topbar">
      <div>
        <h1 class="title">CREATE (Insert Employee)</h1>
        <p class="subtitle">Uses a prepared statement to prevent SQL injection.</p>
      </div>
      <nav class="nav" aria-label="CW-06 navigation">
        <a href="index.php">Home</a>
        <a href="read_employees.php">READ</a>
        <a href="update_employee.php">UPDATE</a>
        <a href="delete_employee.php">DELETE</a>
      </nav>
    </div>

    <section class="card">
      <form method="post">
        <div class="grid">
          <div class="field">
            <label for="emp_name">Employee Name</label>
            <input id="emp_name" name="emp_name" required />
          </div>
          <div class="field">
            <label for="job_name">Job Title</label>
            <input id="job_name" name="job_name" required />
          </div>
          <div class="field">
            <label for="salary">Salary</label>
            <input id="salary" name="salary" type="number" step="0.01" min="0" required />
          </div>
          <div class="field">
            <label for="hire_date">Hire Date</label>
            <input id="hire_date" name="hire_date" type="date" required />
          </div>
          <div class="field">
            <label for="department_id">Department ID</label>
            <input id="department_id" name="department_id" type="number" min="1" required />
          </div>
          <div class="field">
            <label for="department_name">Department Name</label>
            <input id="department_name" name="department_name" required />
          </div>
        </div>

        <div class="actions">
          <button class="btn" type="submit">Insert</button>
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

