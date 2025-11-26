<?php 
include 'koneksi.php';
$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM customers WHERE customerNumber='$id'");
$row = mysqli_fetch_assoc($result);

if (isset($_POST['submit'])) {
    $customerName = $_POST['customerName'];
    $contactFirstName = $_POST['contactFirstName'];
    $contactLastName = $_POST['contactLastName'];
    $phone = $_POST['phone'];
    $city = $_POST['city'];
    $country = $_POST['country'];

    // VALIDASI
    if (!is_numeric(str_replace(['+', '-', ' '], '', $phone))) {
        echo "Nomor telepon harus berupa angka!";
        exit;
    }

    $query = "UPDATE customers SET 
        customerName='$customerName', 
        contactFirstName='$contactFirstName', 
        contactLastName='$contactLastName', 
        phone='$phone', 
        city='$city', 
        country='$country' 
        WHERE customerNumber='$id'";

    if (mysqli_query($conn, $query)) {
        header("Location: list_customers.php");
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
    <h2>Edit Customer</h2>
    <form method="POST">
        <label>Customer Name</label>
        <input type="text" name="customerName" value="<?= $row['customerName'] ?>" required>

        <label>Contact First Name</label>
        <input type="text" name="contactFirstName" value="<?= $row['contactFirstName'] ?>" required>

        <label>Contact Last Name</label>
        <input type="text" name="contactLastName" value="<?= $row['contactLastName'] ?>" required>

        <label>Phone</label>
        <input type="text" name="phone" value="<?= $row['phone'] ?>" required pattern="\d+">

        <label>City</label>
        <input type="text" name="city" value="<?= $row['city'] ?>" required>

        <label>Country</label>
        <input type="text" name="country" value="<?= $row['country'] ?>" required>

        <button type="submit" name="submit">Update</button>
    </form>
</div>