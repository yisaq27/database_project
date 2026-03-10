<?php
include "../config/database.php";
include "../includes/header.php";

$sql = "
    SELECT 
        o.order_id,
        o.status AS order_status,
        c.first_name,
        c.last_name,
        v.plate_number,
        p.amount,
        p.payment_status
    FROM wash_order o
    JOIN vehicle v ON o.vehicle_id = v.vehicle_id
    JOIN customer c ON v.customer_id = c.customer_id
    LEFT JOIN payment p ON o.order_id = p.order_id
    ORDER BY o.order_id DESC
";

$result = mysqli_query($connection, $sql);
?>

<h3>View Orders</h3>

<table border="1" cellpadding="6">
    <tr>
        <th>Order ID</th>
        <th>Customer</th>
        <th>Vehicle</th>
        <th>Order Status</th>
        <th>Amount</th>
        <th>Payment Status</th>
    </tr>

    <?php
    while ($row = mysqli_fetch_assoc($result)) {
        $customer_name = $row["last_name"] . " " . $row["first_name"];

        $amount = $row["amount"];
        if ($amount === null) {
            $amount = "-";
        }

        $payment_status = $row["payment_status"];
        if ($payment_status === null) {
            $payment_status = "-";
        }

        echo "<tr>";
        echo "<td>" . $row["order_id"] . "</td>";
        echo "<td>" . $customer_name . "</td>";
        echo "<td>" . $row["plate_number"] . "</td>";
        echo "<td>" . $row["order_status"] . "</td>";
        echo "<td>" . $amount . "</td>";
        echo "<td>" . $payment_status . "</td>";
        echo "</tr>";
    }
    ?>
</table>

<br>
<a href="../home.php">Home</a>

<?php
include "../includes/footer.php";
?>