<?php
// edit.php

// Database connection
$host = "localhost";
$user = "root";  // change if you set another user
$pass = "";      // your MySQL password
$db   = "employee_db"; // your database name

$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get employee ID from URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Fetch employee data
    $result = $conn->query("SELECT * FROM employees WHERE id=$id");
    $employee = $result->fetch_assoc();
}

// Update employee data
if (isset($_POST['update'])) {
    $name       = $_POST['name'];
    $email      = $_POST['email'];
    $phone      = $_POST['phone'];
    $department = $_POST['department'];
    $salary     = $_POST['salary'];

    $sql = "UPDATE employees 
            SET name='$name', email='$email', phone='$phone', department='$department', salary='$salary' 
            WHERE id=$id";

    if ($conn->query($sql)) {
        header("Location: index.php?msg=Employee Updated Successfully");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Employee</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #ff7e5f, #feb47b); /* orange-pink gradient */
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
        }
        .card {
            max-width: 550px;
            margin: auto;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
            border: none;
            background: #fff9f7;
        }
        .card-header {
            background: linear-gradient(135deg, #ff6f61, #ff9472);
            color: white;
            text-align: center;
            font-size: 1.3rem;
            font-weight: 600;
            border-top-left-radius: 12px;
            border-top-right-radius: 12px;
        }
        .form-control {
            border-radius: 8px;
            border: 1px solid #ffd4c4;
        }
        .btn-success {
            width: 100%;
            font-weight: bold;
            border-radius: 8px;
            transition: 0.3s;
            background: linear-gradient(135deg, #ff7e5f, #feb47b);
            border: none;
        }
        .btn-success:hover {
            background: linear-gradient(135deg, #ff9472, #ff6f61);
            transform: scale(1.03);
        }
    </style>
</head>
<body class="container mt-5">

    <div class="card">
        <div class="card-header">✏️ Edit Employee</div>
        <div class="card-body">
            <form method="POST">
                <input type="text" name="name" value="<?= $employee['name'] ?>" class="form-control mb-3" placeholder="Full Name" required>
                <input type="email" name="email" value="<?= $employee['email'] ?>" class="form-control mb-3" placeholder="Email" required>
                <input type="text" name="phone" value="<?= $employee['phone'] ?>" class="form-control mb-3" placeholder="Phone">
                <input type="text" name="department" value="<?= $employee['department'] ?>" class="form-control mb-3" placeholder="Department">
                <input type="number" step="0.01" name="salary" value="<?= $employee['salary'] ?>" class="form-control mb-3" placeholder="Salary">
                
                <button type="submit" name="update" class="btn btn-success">Update Employee</button>
            </form>
        </div>
    </div>

</body>
</html>
