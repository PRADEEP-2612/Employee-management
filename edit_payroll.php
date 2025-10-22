<?php include 'db.php'; ?>

<?php
$id = $_GET['id'];
$result = $conn->query("SELECT * FROM payroll WHERE id=$id");
$payroll = $result->fetch_assoc();

if (isset($_POST['update'])) {
    $basic = $_POST['basic_salary'];
    $allowances = $_POST['allowances'];
    $deductions = $_POST['deductions'];
    $pay_date = $_POST['pay_date'];

    $net_salary = $basic + $allowances - $deductions;

    $sql = "UPDATE payroll SET basic_salary='$basic', allowances='$allowances', 
            deductions='$deductions', net_salary='$net_salary', pay_date='$pay_date'
            WHERE id=$id";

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
    <title>Edit Payroll</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">

    <h2>Edit Payroll</h2>
    <form method="POST">
        <input type="number" step="0.01" name="basic_salary" value="<?= $payroll['basic_salary'] ?>" class="form-control mb-2" required>
        <input type="number" step="0.01" name="allowances" value="<?= $payroll['allowances'] ?>" class="form-control mb-2" required>
        <input type="number" step="0.01" name="deductions" value="<?= $payroll['deductions'] ?>" class="form-control mb-2" required>
        <input type="date" name="pay_date" value="<?= $payroll['pay_date'] ?>" class="form-control mb-2" required>

        <button type="submit" name="update" class="btn btn-success">Update Payroll</button>
    </form>

</body>
</html>


