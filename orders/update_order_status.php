<?php
include "../config/database.php";
include "../includes/header.php";

$orders = mysqli_query($connection, "
    SELECT o.order_id, o.status, v.plate_number, c.first_name, c.last_name
    FROM wash_order o
    JOIN vehicle v ON o.vehicle_id = v.vehicle_id
    JOIN customer c ON v.customer_id = c.customer_id
    ORDER BY o.order_id DESC
");

if (isset($_POST["submit"])) {
    $order_id = $_POST["order_id"];
    $status = $_POST["status"];

    $sql = "UPDATE wash_order
            SET status = '$status'
            WHERE order_id = $order_id";

    if (mysqli_query($connection, $sql)) {
        echo "Order status updated successfully!";
    } else {
        echo "Could not update order status.";
    }
}
?>

<h3>Update Order Status</h3>

<form method="POST">
    Order:
    <select name="order_id" required>
        <option value="">Select Order</option>
        <?php while ($row = mysqli_fetch_assoc($orders)) { ?>
            <option value="<?php echo $row["order_id"]; ?>">
                Order <?php echo $row["order_id"]; ?> -
                <?php echo $row["plate_number"]; ?> -
                <?php echo $row["first_name"] . " " . $row["last_name"]; ?> -
                <?php echo $row["status"]; ?>
            </option>
        <?php } ?>
    </select>

    <br><br>

    New Status:
    <select name="status" required>
        <option value="BOOKED">BOOKED</option>
        <option value="IN_PROGRESS">IN_PROGRESS</option>
        <option value="COMPLETED">COMPLETED</option>
        <option value="CANCELLED">CANCELLED</option>
    </select>

    <br><br>

    <input type="submit" name="submit" value="Update Status">
</form>

<br>
<a href="view_orders.php">Back to Orders</a>

<?php
include "../includes/footer.php";
?>