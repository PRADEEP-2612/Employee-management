<?php include 'db.php'; ?>

<?php
if (isset($_POST['submit'])) {
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $dept  = $_POST['department'];
    $salary= $_POST['salary'];

    $sql = "INSERT INTO employees (name, email, phone, department, salary) 
            VALUES ('$name', '$email', '$phone', '$dept', '$salary')";
    if ($conn->query($sql)) {
        header("Location: index.php");
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Employee</title>
    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        /* Background */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #ffecd2, #fcb69f);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }

        /* Form Container */
        .form-box {
            background: #ffffff;
            padding: 35px;
            border-radius: 15px;
            width: 100%;
            max-width: 500px;
            box-shadow: 0 6px 25px rgba(0,0,0,0.15);
        }

        /* Heading */
        h2 {
            text-align: center;
            color: #e65100;
            font-weight: bold;
            margin-bottom: 25px;
        }

        /* Input fields */
        .form-control {
            border-radius: 10px;
            padding: 12px;
            border: 1px solid #ffb74d;
        }
        .form-control:focus {
            border-color: #ff7043;
            box-shadow: 0 0 8px rgba(255, 112, 67, 0.4);
        }

        /* Button */
        .btn-success {
            background: #ff7043;
            border: none;
            padding: 12px;
            border-radius: 10px;
            font-weight: bold;
            transition: 0.3s;
            width: 100%;
        }
        .btn-success:hover {
            background: #d84315;
        }

        /* Back link */
        .back-link {
            display: block;
            margin-top: 15px;
            text-align: center;
        }
        .back-link a {
            text-decoration: none;
            font-weight: bold;
            color: #ff7043;
        }
        .back-link a:hover {
            color: #d84315;
        }
    </style>
</head>
<body>
    <div class="form-box">
        <h2>➕ Add Employee</h2>
        <form method="POST">
            <input type="text" name="name" class="form-control mb-3" placeholder="Full Name" required>
            <input type="email" name="email" class="form-control mb-3" placeholder="Email Address" required>
            <input type="text" name="phone" class="form-control mb-3" placeholder="Phone Number">
            <input type="text" name="department" class="form-control mb-3" placeholder="Department">
            <input type="number" step="0.01" name="salary" class="form-control mb-3" placeholder="Salary">
            <button type="submit" name="submit" class="btn btn-success">💾 Save Employee</button>
        </form>
        <div class="back-link">
            <a href="index.php">⬅ Back to Employee List</a>
        </div>
    </div>
</body>
</html>
