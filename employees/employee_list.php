<?php
include "../config/database.php";
include "../includes/header.php";

$result = mysqli_query($connection, "SELECT * FROM employee ORDER BY employee_id DESC");
?>

<h3>Employee List</h3>

<table border="1" cellpadding="6">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Phone</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?php echo $row["employee_id"]; ?></td>
        <td><?php echo $row["first_name"] . " " . $row["last_name"]; ?></td>
        <td><?php echo $row["phone"]; ?></td>
    </tr>
    <?php } ?>
</table>

<br>
<a href="add_employee.php">Add Employee</a> |
<a href="../home.php">Back to Home</a>

<?php
include "../includes/footer.php";
?>