<?php
include "../config/database.php";
include "../includes/header.php";

$sql = "SELECT vehicle.*, customer.first_name, customer.last_name
        FROM vehicle
        JOIN customer ON vehicle.customer_id = customer.customer_id
        ORDER BY vehicle.vehicle_id DESC";

$result = mysqli_query($connection, $sql);
?>

<h3>Vehicle List</h3>

<table border="1" cellpadding="6">
    <tr>
        <th>ID</th>
        <th>Plate</th>
        <th>Brand</th>
        <th>Model</th>
        <th>Type</th>
        <th>Customer</th>
        <th>Edit</th>
        
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?php echo $row["vehicle_id"]; ?></td>
        <td><?php echo $row["plate_number"]; ?></td>
        <td><?php echo $row["brand"]; ?></td>
        <td><?php echo $row["model"]; ?></td>
        <td><?php echo $row["vehicle_type"]; ?></td>
        <td><?php echo $row["first_name"] . " " . $row["last_name"]; ?></td>
        <td><a href="edit_vehicle.php?vehicle_id=<?php echo $row["vehicle_id"]; ?>">Edit</a></td>
    </tr>
    <?php } ?>
</table>

<br>
<a href="../home.php">Back to Home</a>

<?php
include "../includes/footer.php";
?>