<?php 
include 'koneksi.php';

if (isset($_POST['submit'])) {
    $employeeNumber = $_POST['employeeNumber'];
    $firstName = $_POST['firstName'];
    $lastName = $_POST['lastName'];
    $extension = $_POST['extension'];
    $email = $_POST['email'];
    $officeCode = $_POST['officeCode'];
    $reportsTo = $_POST['reportsTo'];
    $jobTitle = $_POST['jobTitle'];

    // VALIDASI
    if (!is_numeric($employeeNumber)) {
        echo "Employee Number harus angka!";
        exit;
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Format email tidak valid!";
        exit;
    }

    $query = "INSERT INTO employees (employeeNumber, lastName, firstName, extension, email, officeCode, reportsTo, jobTitle)
              VALUES ('$employeeNumber', '$lastName', '$firstName', '$extension', '$email', '$officeCode', '$reportsTo', '$jobTitle')";

    if (mysqli_query($conn, $query)) {
        header("Location: list_employees.php");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<div class="form-container">
    <h2>Tambah Employee</h2>
    <form method="POST">
        <label>Employee Number</label>
        <input type="text" name="employeeNumber" required pattern="\d+">

        <label>First Name</label>
        <input type="text" name="firstName" required>

        <label>Last Name</label>
        <input type="text" name="lastName" required>

        <label>Extension</label>
        <input type="text" name="extension" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Office Code</label>
        <input type="text" name="officeCode" required>

        <label>Reports To</label>
        <input type="text" name="reportsTo" pattern="\d*">

        <label>Job Title</label>
        <input type="text" name="jobTitle" required>

        <button type="submit" name="submit">Simpan</button>
    </form>
</div>

<style>
.form-container {
    max-width: 500px;
    margin: 20px auto;
    padding: 20px;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-family: Arial, sans-serif;
    background-color: #f9f9f9;
}

.form-container h2 {
    text-align: center;
    color: #333;
}

.form-container label {
    display: block;
    margin-bottom: 5px;
    font-weight: bold;
}

.form-container input[type="text"],
.form-container input[type="email"] {
    width: 100%;
    padding: 8px;
    margin-bottom: 15px;
    border: 1px solid #ccc;
    border-radius: 4px;
    box-sizing: border-box;
}

.form-container button {
    background-color: rgb(69, 119, 160);
    color: white;
    padding: 10px 15px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
}

.form-container button:hover {
    background-color: rgb(69, 119, 160);
}
</style>