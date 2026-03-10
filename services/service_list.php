<?php
include "../config/database.php";
include "../includes/header.php";

$result = mysqli_query($connection, "SELECT * FROM service ORDER BY service_id DESC");
?>

<h3>Service List</h3>

<table border="1" cellpadding="6">
    <tr>
        <th>ID</th>
        <th>Service Name</th>
        <th>Base Price</th>
        <th>Duration</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?php echo $row["service_id"]; ?></td>
        <td><?php echo $row["service_name"]; ?></td>
        <td><?php echo $row["base_price"]; ?></td>
        <td><?php echo $row["duration_minutes"]; ?> min</td>
    </tr>
    <?php } ?>
</table>

<br>
<a href="add_service.php">Add Service</a> |
<a href="../home.php">Back to Home</a>

<?php
include "../includes/footer.php";
?>