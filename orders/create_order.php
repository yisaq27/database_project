<?php
include "../config/database.php";
include "../includes/header.php";

$customer_id = "";

if (isset($_GET["customer_id"])) {
    $customer_id = $_GET["customer_id"];
}

if ($customer_id != "") {
    $vehicles = mysqli_query($connection, "
        SELECT * FROM vehicle
        WHERE customer_id = $customer_id
        ORDER BY plate_number
    ");
} else {
    $vehicles = mysqli_query($connection, "SELECT * FROM vehicle ORDER BY plate_number");
}

if (isset($_POST["submit"])) {

    $vehicle_id = $_POST["vehicle_id"];
    $status = $_POST["status"];

    $sql = "INSERT INTO wash_order (status, vehicle_id)
            VALUES ('$status', '$vehicle_id')";

    if (mysqli_query($connection, $sql)) {
        $order_id = mysqli_insert_id($connection);
        header("Location: add_services_to_order.php?order_id=$order_id");
        exit;
    } else {
        echo "Could not create order.";
    }
}
?>

<h3>Create Order</h3>

<form method="POST">
    Vehicle:
    <select name="vehicle_id" required>
        <option value="">Select Vehicle</option>

        <?php while ($row = mysqli_fetch_assoc($vehicles)) { ?>
            <option value="<?php echo $row["vehicle_id"]; ?>">
                <?php echo $row["plate_number"] . " - " . $row["brand"] . " " . $row["model"]; ?>
            </option>
        <?php } ?>
    </select>

    <br><br>

    Status:
    <select name="status" required>
        <option value="BOOKED">BOOKED</option>
        <option value="IN_PROGRESS">IN_PROGRESS</option>
        <option value="COMPLETED">COMPLETED</option>
        <option value="CANCELLED">CANCELLED</option>
    </select>

    <br><br>

    <input type="submit" name="submit" value="Create Order">
</form>

<br>
<a href="../home.php">Back to Home</a>

<?php
include "../includes/footer.php";
?>