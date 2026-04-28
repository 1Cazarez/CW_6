<?php
require "db.php";

$action = $_POST['action'] ?? '';

if ($action === 'update') {
    $empId     = (int)$_POST['emp_id'];
    $newSalary = (float)$_POST['new_salary'];
    $newJob    = trim($_POST['new_job']);
    $stmt = $conn->prepare("UPDATE employees SET salary = ?, job_name = ? WHERE emp_id = ?");
    $stmt->bind_param("dsi", $newSalary, $newJob, $empId);
    $stmt->execute();
    $stmt->close();
}

if ($action === 'delete') {
    $empId = (int)$_POST['emp_id'];
    $stmt = $conn->prepare("DELETE FROM employees WHERE emp_id = ?");
    $stmt->bind_param("i", $empId);
    $stmt->execute();
    $stmt->close();
}

$result = $conn->query(
    "SELECT emp_id, emp_name, job_name, salary
     FROM employees
     ORDER BY emp_id DESC"
);
?>
<!DOCTYPE html>
<html>

<head>
    <title>Employees</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <a href="employee_demo.php"><button>← Back</button></a>
    <h1>Employee Records</h1>
    <p>Total rows: <?php echo $result->num_rows; ?></p>
    <table border="1" cellpadding="8">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Job</th>
            <th>Salary</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['emp_id'] ?></td>
                <td><?= htmlspecialchars($row['emp_name']) ?></td>

                <td>
                    <span id="job-text-<?= $row['emp_id'] ?>"><?= htmlspecialchars($row['job_name']) ?></span>
                    <input id="job-input-<?= $row['emp_id'] ?>" value="<?= htmlspecialchars($row['job_name']) ?>" style="display:none;" />
                </td>

                <td>
                    <span id="sal-text-<?= $row['emp_id'] ?>">$<?= number_format($row['salary'], 2) ?></span>
                    <input id="sal-input-<?= $row['emp_id'] ?>" type="number" step="0.01" value="<?= $row['salary'] ?>" style="display:none;" />
                </td>

                <td>
                    <button onclick="toggleEdit(<?= $row['emp_id'] ?>)" id="edit-btn-<?= $row['emp_id'] ?>">Edit</button>

                    <form method="post" style="display:inline;">
                        <input type="hidden" name="action" value="update" />
                        <input type="hidden" name="emp_id" value="<?= $row['emp_id'] ?>" />
                        <input type="hidden" name="new_job" id="hidden-job-<?= $row['emp_id'] ?>" />
                        <input type="hidden" name="new_salary" id="hidden-sal-<?= $row['emp_id'] ?>" />
                        <button type="submit" id="save-btn-<?= $row['emp_id'] ?>" style="display:none;" onclick="prepSave(<?= $row['emp_id'] ?>)">Save</button>
                    </form>

                    <form method="post" style="display:inline;" onsubmit="return confirm('Delete ID <?= $row['emp_id'] ?>?');">
                        <input type="hidden" name="action" value="delete" />
                        <input type="hidden" name="emp_id" value="<?= $row['emp_id'] ?>" />
                        <button type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
    <?php $conn->close(); ?>

    <script>
        function toggleEdit(id) {
            const editing = document.getElementById('job-input-' + id).style.display === 'none';
            document.getElementById('job-text-' + id).style.display = editing ? 'none' : 'inline';
            document.getElementById('sal-text-' + id).style.display = editing ? 'none' : 'inline';
            document.getElementById('job-input-' + id).style.display = editing ? 'inline' : 'none';
            document.getElementById('sal-input-' + id).style.display = editing ? 'inline' : 'none';
            document.getElementById('save-btn-' + id).style.display = editing ? 'inline' : 'none';
            document.getElementById('edit-btn-' + id).textContent = editing ? 'Cancel' : 'Edit';
        }

        function prepSave(id) {
            document.getElementById('hidden-job-' + id).value = document.getElementById('job-input-' + id).value;
            document.getElementById('hidden-sal-' + id).value = document.getElementById('sal-input-' + id).value;
        }
    </script>
</body>

</html>