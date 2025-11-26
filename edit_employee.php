<?php 
include 'koneksi.php';
$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM employees WHERE employeeNumber='$id'");
$row = mysqli_fetch_assoc($result);

if (isset($_POST['submit'])) {
    $firstName = $_POST['firstName'];
    $lastName = $_POST['lastName'];
    $extension = $_POST['extension'];
    $email = $_POST['email'];
    $officeCode = $_POST['officeCode'];
    $reportsTo = $_POST['reportsTo'];
    $jobTitle = $_POST['jobTitle'];

    // VALIDASI
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Format email tidak valid!";
        exit;
    }

    $query = "UPDATE employees SET
        firstName='$firstName',
        lastName='$lastName',
        extension='$extension',
        email='$email',
        officeCode='$officeCode',
        reportsTo='$reportsTo',
        jobTitle='$jobTitle'
        WHERE employeeNumber='$id'";

    if (mysqli_query($conn, $query)) {
        header("Location: list_employees.php");
    } else {
        echo "Gagal update: " . mysqli_error($conn);
    }
}
?>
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

.form-container input[type="text"] {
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
<div class="form-container">
    <h2>Edit Employee</h2>
    <form method="POST">
        <label>First Name</label>
        <input type="text" name="firstName" value="<?= $row['firstName'] ?>" required>

        <label>Last Name</label>
        <input type="text" name="lastName" value="<?= $row['lastName'] ?>" required>

        <label>Extension</label>
        <input type="text" name="extension" value="<?= $row['extension'] ?>" required>

        <label>Email</label>
        <input type="email" name="email" value="<?= $row['email'] ?>" required>

        <label>Office Code</label>
        <input type="text" name="officeCode" value="<?= $row['officeCode'] ?>" required>

        <label>Reports To</label>
        <input type="text" name="reportsTo" value="<?= $row['reportsTo'] ?>" pattern="\d*">

        <label>Job Title</label>
        <input type="text" name="jobTitle" value="<?= $row['jobTitle'] ?>" required>

        <button type="submit" name="submit">Update</button>
    </form>
</div>