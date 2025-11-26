<?php 
include 'koneksi.php';

if (isset($_POST['submit'])) {
    $customerNumber = $_POST['customerNumber'];
    $customerName = $_POST['customerName'];
    $contactFirstName = $_POST['contactFirstName'];
    $contactLastName = $_POST['contactLastName'];
    $phone = $_POST['phone'];
    $city = $_POST['city'];
    $country = $_POST['country'];

    // VALIDASI SERVER-SIDE
    if (!is_numeric($customerNumber)) {
        echo "Customer Number harus angka!";
        exit;
    }
    if (!is_numeric(str_replace(['+', '-', ' '], '', $phone))) {
        echo "Nomor telepon tidak valid!";
        exit;
    }

    $query = "INSERT INTO customers (customerNumber, customerName, contactFirstName, contactLastName, phone, city, country)
              VALUES ('$customerNumber', '$customerName', '$contactFirstName', '$contactLastName', '$phone', '$city', '$country')";

    if (mysqli_query($conn, $query)) {
        header("Location: list_customers.php");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<div class="form-container">
    <h2>Tambah Customer</h2>
    <form method="POST">
        <label>Customer Number</label>
        <input type="text" name="customerNumber" required pattern="\d+">

        <label>Customer Name</label>
        <input type="text" name="customerName" required>

        <label>Contact First Name</label>
        <input type="text" name="contactFirstName" required>

        <label>Contact Last Name</label>
        <input type="text" name="contactLastName" required>

        <label>Phone</label>
        <input type="text" name="phone" required pattern="\d+">

        <label>City</label>
        <input type="text" name="city" required>

        <label>Country</label>
        <input type="text" name="country" required>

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