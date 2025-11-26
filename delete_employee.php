<?php 
include 'koneksi.php';
$id = $_GET['id'];

$query = "DELETE FROM employees WHERE employeeNumber='$id'";

if (mysqli_query($conn, $query)) {
    header("Location: list_employees.php");
} else {
    echo "Gagal hapus: " . mysqli_error($conn);
}
?>
