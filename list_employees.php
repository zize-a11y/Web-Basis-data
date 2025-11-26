<?php 
include 'koneksi.php';
$result = mysqli_query($conn, "SELECT * FROM employees");
?>
<style>
.table-custom {
    border-collapse: collapse;
    width: 100%;
    font-family: Arial, sans-serif;
    font-size: 14px;
}

.table-custom th,
.table-custom td {
    border: 1px solid #ddd;
    padding: 8px;
    text-align: left;
}

.table-custom tr:nth-child(even) {
    background-color: #f2f2f2;
}

.table-custom tr:hover {
    background-color: #e9e9e9;
}

.table-custom th {
    padding-top: 10px;
    padding-bottom: 10px;
    background-color: rgba(0, 0, 255, 0.73);
}

.btn {
    display: inline-block;
    padding: 6px 12px;
    font-size: 13px;
    font-family: Arial, sans-serif;
    text-decoration: none;
    border-radius: 4px;
    color: white;
}

.btn-edit {
    background-color: rgba(0, 0, 255, 0.73);
    /* hijau */
}

.btn-edit:hover {
    background-color: rgb(69, 119, 160);
}

.btn-delete {
    background-color: #f44336;
    /* merah */
}

.btn-delete:hover {
    background-color: #da190b;
}
</style>

<h2>Data Employees</h2>
<table class="table-custom">
    <tr>
        <th>No</th>
        <th>Employee Number</th>
        <th>First Name</th>
        <th>Last Name</th>
        <th>Extension</th>
        <th>Email</th>
        <th>Office Code</th>
        <th>Reports To</th>
        <th>Job Title</th>
        <th>Aksi</th>
    </tr>

    <?php 
    $no = 1;
    while($row = mysqli_fetch_assoc($result)): 
    ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= $row['employeeNumber'] ?></td>
        <td><?= $row['firstName'] ?></td>
        <td><?= $row['lastName'] ?></td>
        <td><?= $row['extension'] ?></td>
        <td><?= $row['email'] ?></td>
        <td><?= $row['officeCode'] ?></td>
        <td><?= $row['reportsTo'] ?></td>
        <td><?= $row['jobTitle'] ?></td>
        <td>
            <a href="edit_employee.php?id=<?= $row['employeeNumber'] ?>" class="btn btn-edit">Edit</a>
            <a href="delete_employee.php?id=<?= $row['employeeNumber'] ?>" class="btn btn-delete"
                onclick="return confirm('Hapus data?')">Hapus</a>
        </td>

    </tr>
    <?php endwhile; ?>
</table>

<br>
<a href="add_employee.php">Tambah Employee</a>