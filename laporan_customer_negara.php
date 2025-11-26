<?php 

include 'koneksi.php';

// Query SQL untuk menghitung jumlah customer per negara
$query = "SELECT country, COUNT(*) AS jumlah_customer 
          FROM customers 
          GROUP BY country 
          ORDER BY jumlah_customer DESC";

$result = mysqli_query($conn, $query);
?>

<h2>Laporan Jumlah Customer per Negara</h2>
<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>No</th>
        <th>Negara</th>
        <th>Jumlah Customer</th>
    </tr>

    <?php 
    $no = 1;
    while($row = mysqli_fetch_assoc($result)): 
    ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= $row['country'] ?></td>
        <td><?= $row['jumlah_customer'] ?></td>
    </tr>
    <?php endwhile; ?>
</table>

<br>
<a href="list_customers.php">← Kembali ke Daftar Customer</a>
<style>
body {
    font-family: Arial, sans-serif;
}

h2 {
    background-color: #4CAF50;
    color: white;
    padding: 10px;
    border-radius: 5px;
    width: fit-content;
}

table {
    border-collapse: collapse;
    width: 60%;
}

table,
th,
td {
    border: 1px solid #4CAF50;
}

th {
    background-color: #4CAF50;
    color: white;
    padding: 8px;
    text-align: left;
}

td {
    padding: 8px;
}

tr:nth-child(even) {
    background-color: #f2f2f2;
}

a {
    color: #4CAF50;
    text-decoration: none;
    font-weight: bold;
}

a:hover {
    text-decoration: underline;
}
</style>