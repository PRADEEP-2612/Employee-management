<?php include 'db.php'; ?>

<?php
if (isset($_POST['submit'])) {
    $emp_id = $_POST['employee_id'];
    $basic = $_POST['basic_salary'];
    $allowances = $_POST['allowances'];
    $deductions = $_POST['deductions'];
    $pay_date = $_POST['pay_date'];

    $net_salary = $basic + $allowances - $deductions;

    $sql = "INSERT INTO payroll (employee_id, basic_salary, allowances, deductions, net_salary, pay_date)
            VALUES ('$emp_id', '$basic', '$allowances', '$deductions', '$net_salary', '$pay_date')";

    if ($conn->query($sql)) {
        header("Location: payroll.php");
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Payroll</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    <style>
        body {
            background: linear-gradient(135deg, #00c6ff, #0072ff);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Segoe UI', sans-serif;
        }
        .form-container {
            background: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
            width: 500px;
        }
        h2 {
            text-align: center;
            margin-bottom: 25px;
            font-weight: bold;
            color: #0072ff;
        }
        label {
            font-weight: 600;
            color: #444;
        }
        .form-control {
            border-radius: 10px;
            padding: 10px;
        }
        .btn-success {
            width: 100%;
            font-size: 18px;
            border-radius: 12px;
            background: linear-gradient(135deg, #28a745, #218838);
            border: none;
        }
        .btn-success:hover {
            background: linear-gradient(135deg, #218838, #1e7e34);
        }
    </style>
</head>
<body>

    <div class="form-container">
        <h2>Add Payroll</h2>
        <form method="POST">
            <label>Employee</label>
            <select name="employee_id" class="form-control mb-3" required>
                <option value="">Select Employee</option>
                <?php
                $res = $conn->query("SELECT * FROM employees");
                while ($emp = $res->fetch_assoc()) {
                    echo "<option value='{$emp['id']}'>{$emp['name']}</option>";
                }
                ?>
            </select>

            <label>Basic Salary</label>
            <input type="number" step="0.01" name="basic_salary" class="form-control mb-3" placeholder="Basic Salary" required>

            <label>Allowances</label>
            <input type="number" step="0.01" name="allowances" class="form-control mb-3" placeholder="Allowances" required>

            <label>Deductions</label>
            <input type="number" step="0.01" name="deductions" class="form-control mb-3" placeholder="Deductions" required>

            <label>Pay Date</label>
            <input type="date" name="pay_date" class="form-control mb-3" required>

            <button type="submit" name="submit" class="btn btn-success">Save Payroll</button>
        </form>
    </div>

</body>
</html>
