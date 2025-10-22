<?php include 'db.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Employee Management</title>
    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <!-- Custom CSS -->
    <style>
        /* Bright Gradient Background */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #ffecd2, #fcb69f);
            min-height: 100vh;
            margin: 0;
            padding: 0;
        }

        /* Card Container */
        .container-box {
            width: 95%;
            max-width: 1100px; 
            margin: 60px auto;
            background: #ffffff;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 6px 25px rgba(0,0,0,0.15);
        }

        /* Title */
        h2 {
            text-align: center;
            color: #e66800ff;
            font-weight: bold;
            margin-bottom: 25px;
        }

        /* Add Employee Button */
        .btn-primary {
            background: #ff7043;
            border: none;
            border-radius: 10px;
            padding: 10px 20px;
            font-weight: bold;
            transition: 0.3s;
        }
        .btn-primary:hover {
            background: #d84315;
        }

        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        table thead {
            background: #ff7043;
            color: #fff;
        }
        table th, table td {
            padding: 14px 16px;
            text-align: left;
        }
        table tbody tr:nth-child(even) {
            background: #fff3e0;
        }
        table tbody tr:hover {
            background: #ffe0b2;
        }

        /* Action Buttons */
        .btn-warning {
            background: #29b6f6;
            border: none;
            font-weight: bold;
        }
        .btn-warning:hover {
            background: #0288d1;
        }
        .btn-danger {
            background: #ef5350;
            border: none;
            font-weight: bold;
        }
        .btn-danger:hover {
            background: #c62828;
        }
    </style>
</head>
<body>

    <div class="container-box">
        <h2>🌟 Employee List 🌟</h2>
        <div class="d-flex justify-content-end">
            <a href="add.php" class="btn btn-primary mb-3">+ Add Employee</a>
        </div>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th><th>Name</th><th>Email</th><th>Phone</th>
                    <th>Department</th><th>Salary</th><th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $result = $conn->query("SELECT * FROM employees");
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['name']}</td>
                        <td>{$row['email']}</td>
                        <td>{$row['phone']}</td>
                        <td>{$row['department']}</td>
                        <td>{$row['salary']}</td>
                        <td>
                            <a href='edit.php?id={$row['id']}' class='btn btn-warning btn-sm'>Edit</a>
                            <a href='delete.php?id={$row['id']}' class='btn btn-danger btn-sm'>Delete</a>
                        </td>
                    </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

</body>
</html>
