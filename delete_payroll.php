<?php include 'db.php'; ?>

<?php
$id = $_GET['id'];
$conn->query("DELETE FROM payroll WHERE id=$id");
header("Location: payroll.php");
?>
