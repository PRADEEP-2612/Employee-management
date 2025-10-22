<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Payroll Management</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    <style>
        body {
            background: linear-gradient(120deg, #89f7fe, #66a6ff);
            min-height: 100vh;
            padding: 30px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
            font-weight: bold;
            color: #fff;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }
        .btn {
            border-radius: 20px;
            font-weight: bold;
        }
        .table {
            background: #fff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0px 4px 15px rgba(0,0,0,0.2);
        }
        th {
            background: #007bff;
            color: white;
            text-align: center;
        }
        td {
            text-align: center;
            vertical-align: middle;
        }
        .btn-warning {
            background-color: #ffc107;
            border: none;
        }
        .btn-danger {
            background-color: #e74c3c;
            border: none;
        }
        .btn-primary {
            background: #007bff;
        }
        .btn-secondary {
            background: #6c757d;
        }
    </style>
</head>
<body class="container">

    <h2>Payroll Records</h2>
    <div class="d-flex justify-content-between mb-3">
        <a href="add_payroll.php" class="btn btn-primary">+ Add Payroll</a>
        <a href="index.php" class="btn btn-secondary">← Back to Employees</a>
    </div>

    <table class="table table-bordered table-striped">
        <tr>
            <th>ID</th><th>Employee</th><th>Basic Salary</th><th>Allowances</th>
            <th>Deductions</th><th>Net Salary</th><th>Pay Date</th><th>Action</th>
        </tr>
        <?php
        $sql = "SELECT payroll.*, employees.name 
                FROM payroll 
                JOIN employees ON payroll.employee_id = employees.id";
        $result = $conn->query($sql);
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['name']}</td>
                <td>₹ {$row['basic_salary']}</td>
                <td>₹ {$row['allowances']}</td>
                <td>₹ {$row['deductions']}</td>
                <td><b style='color:green;'>₹ {$row['net_salary']}</b></td>
                <td>{$row['pay_date']}</td>
                <td>
                    <a href='edit_payroll.php?id={$row['id']}' class='btn btn-warning btn-sm'>Edit</a>
                    <a href='delete_payroll.php?id={$row['id']}' class='btn btn-danger btn-sm'>Delete</a>
                </td>
            </tr>";
        }
        ?>
    </table>

</body>
</html>
