<?php
include "../config/database.php";
include "../includes/header.php";

if (!isset($_GET["customer_id"])) {
    echo "Customer ID missing.";
    include "../includes/footer.php";
    exit;
}

$customer_id = $_GET["customer_id"];

mysqli_query($connection, "
    UPDATE membership_subscription
    SET status = 'EXPIRED'
    WHERE status = 'ACTIVE' AND end_date < CURDATE()
");

$customer_query = mysqli_query($connection, "
    SELECT * FROM customer
    WHERE customer_id = $customer_id
");

$customer = mysqli_fetch_assoc($customer_query);

if (!$customer) {
    echo "Customer not found.";
    include "../includes/footer.php";
    exit;
}
?>

<h3>Customer Details</h3>

<h4>Customer Information</h4>
<table border="1" cellpadding="6">
    <tr>
        <th>ID</th>
        <td><?php echo $customer["customer_id"]; ?></td>
    </tr>
    <tr>
        <th>First Name</th>
        <td><?php echo $customer["first_name"]; ?></td>
    </tr>
    <tr>
        <th>Last Name</th>
        <td><?php echo $customer["last_name"]; ?></td>
    </tr>
    <tr>
        <th>Phone</th>
        <td><?php echo $customer["phone"]; ?></td>
    </tr>
</table>

<br>

<a href="edit_customer.php?customer_id=<?php echo $customer_id; ?>">Edit Customer</a>

<br><br>

<h4>Membership</h4>

<?php
$membership_query = mysqli_query($connection, "
    SELECT ms.subscription_id, ms.start_date, ms.end_date, ms.status, mp.plan_name
    FROM membership_subscription ms
    JOIN membership_plan mp ON ms.plan_id = mp.plan_id
    WHERE ms.customer_id = $customer_id
    ORDER BY ms.subscription_id DESC
    LIMIT 1
");

if (mysqli_num_rows($membership_query) > 0) {
    $membership = mysqli_fetch_assoc($membership_query);
    ?>

    <table border="1" cellpadding="6">
        <tr>
            <th>Plan</th>
            <td><?php echo $membership["plan_name"]; ?></td>
        </tr>
        <tr>
            <th>Start Date</th>
            <td><?php echo $membership["start_date"]; ?></td>
        </tr>
        <tr>
            <th>End Date</th>
            <td><?php echo $membership["end_date"]; ?></td>
        </tr>
        <tr>
            <th>Status</th>
            <td><?php echo $membership["status"]; ?></td>
        </tr>
    </table>

    <br>
    <a href="../membership/edit_membership.php?subscription_id=<?php echo $membership["subscription_id"]; ?>">
        Edit Membership
    </a>

<?php
} else {
    echo "No membership found.<br><br>";
    ?>
    <a href="../membership/add_membership.php?customer_id=<?php echo $customer_id; ?>">
        Add Membership
    </a>
<?php
}
?>

<br><br>

<h4>Vehicles</h4>

<?php
$vehicles = mysqli_query($connection, "
    SELECT * FROM vehicle
    WHERE customer_id = $customer_id
    ORDER BY vehicle_id DESC
");

if (mysqli_num_rows($vehicles) > 0) {
    ?>
    <table border="1" cellpadding="6">
        <tr>
            <th>ID</th>
            <th>Plate</th>
            <th>Brand</th>
            <th>Model</th>
            <th>Type</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($vehicles)) { ?>
        <tr>
            <td><?php echo $row["vehicle_id"]; ?></td>
            <td><?php echo $row["plate_number"]; ?></td>
            <td><?php echo $row["brand"]; ?></td>
            <td><?php echo $row["model"]; ?></td>
            <td><?php echo $row["vehicle_type"]; ?></td>
        </tr>
        <?php } ?>
    </table>
<?php
} else {
    echo "No vehicles found.";
}
?>

<br>
<a href="../vehicles/add_vehicle.php?customer_id=<?php echo $customer_id; ?>">Add Vehicle</a>

<br><br>

<h4>Wash History</h4>

<?php
$orders = mysqli_query($connection, "
    SELECT o.order_id, o.status, v.plate_number, p.amount, p.payment_status
    FROM wash_order o
    JOIN vehicle v ON o.vehicle_id = v.vehicle_id
    LEFT JOIN payment p ON o.order_id = p.order_id
    WHERE v.customer_id = $customer_id
    ORDER BY o.order_id DESC
");

if (mysqli_num_rows($orders) > 0) {
    ?>
    <table border="1" cellpadding="6">
        <tr>
            <th>Order ID</th>
            <th>Vehicle</th>
            <th>Status</th>
            <th>Amount</th>
            <th>Payment Status</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($orders)) { ?>
        <tr>
            <td><?php echo $row["order_id"]; ?></td>
            <td><?php echo $row["plate_number"]; ?></td>
            <td><?php echo $row["status"]; ?></td>
            <td><?php echo $row["amount"] ? $row["amount"] : "-"; ?></td>
            <td><?php echo $row["payment_status"] ? $row["payment_status"] : "-"; ?></td>
        </tr>
        <?php } ?>
    </table>
<?php
} else {
    echo "No wash history found.";
}
?>

<br>
<a href="../orders/create_order.php?customer_id=<?php echo $customer_id; ?>">Create Order</a>

<br><br>
<a href="search_customer.php">Back to Search</a> |
<a href="../home.php">Back to Home</a>

<?php
include "../includes/footer.php";
?>