<?php
require __DIR__ . "/db.php";

$result = $conn->query(
  "SELECT emp_id, emp_name, job_name, salary, hire_date, department_id, department_name
   FROM employees
   ORDER BY emp_id DESC"
);
if (!$result) {
  die("Error: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>READ — Employees</title>
  <link rel="stylesheet" href="css/style.css" />
</head>
<body>
  <div class="wrap">
    <div class="topbar">
      <div>
        <h1 class="title">READ (Employee Records)</h1>
        <p class="subtitle">All output is sanitized with <code>htmlspecialchars()</code>.</p>
      </div>
      <nav class="nav" aria-label="CW-06 navigation">
        <a href="index.php">Home</a>
        <a href="employee_demo.php">Demo Form</a>
        <a href="create_employee.php">CREATE</a>
        <a href="update_employee.php">UPDATE</a>
        <a href="delete_employee.php">DELETE</a>
      </nav>
    </div>

    <section class="card">
      <p class="hint">Total rows: <strong><?= (int)$result->num_rows ?></strong></p>

      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Job</th>
            <th>Salary</th>
            <th>Hire Date</th>
            <th>Dept ID</th>
            <th>Dept Name</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?= (int)$row['emp_id'] ?></td>
              <td><?= htmlspecialchars($row['emp_name']) ?></td>
              <td><?= htmlspecialchars($row['job_name']) ?></td>
              <td>$<?= htmlspecialchars(number_format((float)$row['salary'], 2)) ?></td>
              <td><?= htmlspecialchars($row['hire_date']) ?></td>
              <td><?= (int)$row['department_id'] ?></td>
              <td><?= htmlspecialchars($row['department_name']) ?></td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </section>
  </div>
</body>
</html>
<?php
$result->free();
$conn->close();

