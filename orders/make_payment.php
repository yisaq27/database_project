<?php
include "../config/database.php";
include "../includes/header.php";

$message = "";
$order_id_selected = "";
$amount = "";

if (isset($_GET["order_id"])) {
    $order_id_selected = $_GET["order_id"];

    $sum_query = mysqli_query($connection, "
        SELECT SUM(service.base_price) AS total_amount
        FROM order_service
        JOIN service ON order_service.service_id = service.service_id
        WHERE order_service.order_id = $order_id_selected
    ");

    $sum_row = mysqli_fetch_assoc($sum_query);
    $amount = $sum_row["total_amount"];
}

$orders = mysqli_query($connection, "
    SELECT o.order_id, o.status
    FROM wash_order o
    LEFT JOIN payment p ON o.order_id = p.order_id
    WHERE p.order_id IS NULL
    ORDER BY o.order_id DESC
");

if (isset($_POST["show_amount"])) {
    $order_id_selected = $_POST["order_id"];

    $sum_query = mysqli_query($connection, "
        SELECT SUM(service.base_price) AS total_amount
        FROM order_service
        JOIN service ON order_service.service_id = service.service_id
        WHERE order_service.order_id = $order_id_selected
    ");

    $sum_row = mysqli_fetch_assoc($sum_query);
    $amount = $sum_row["total_amount"];

    if ($amount == "" || $amount == null) {
        $message = "This order has no services.";
        $amount = "";
    }
}

if (isset($_POST["submit"])) {

    $order_id = $_POST["order_id"];
    $method = $_POST["method"];
    $payment_status = $_POST["payment_status"];

    $check = mysqli_query($connection, "SELECT * FROM payment WHERE order_id = $order_id");

    if (mysqli_num_rows($check) > 0) {
        $message = "This order already has a payment.";
        $order_id_selected = $order_id;
    } else {

        $sum_query = mysqli_query($connection, "
            SELECT SUM(service.base_price) AS total_amount
            FROM order_service
            JOIN service ON order_service.service_id = service.service_id
            WHERE order_service.order_id = $order_id
        ");

        $sum_row = mysqli_fetch_assoc($sum_query);
        $amount = $sum_row["total_amount"];

        if ($amount == "" || $amount == null) {
            $message = "This order has no services. Payment cannot be made.";
            $order_id_selected = $order_id;
        } else {

            $sql = "INSERT INTO payment (method, amount, payment_status, order_id)
                    VALUES ('$method', '$amount', '$payment_status', '$order_id')";

            if (mysqli_query($connection, $sql)) {
                echo "Payment saved successfully!";
                echo "<meta http-equiv='refresh' content='1;url=view_orders.php'>";
                include "../includes/footer.php";
                exit;
            } else {
                $message = "Could not save payment.";
                $order_id_selected = $order_id;
            }
        }
    }
}
?>

<h3>Make Payment</h3>

<?php
if ($message != "") {
    echo "<p>$message</p>";
}
?>

<form method="POST">
    Order:
    <select name="order_id" required>
        <option value="">Select Order</option>

        <?php
        while ($row = mysqli_fetch_assoc($orders)) {
            $selected = "";
            if ($order_id_selected == $row["order_id"]) {
                $selected = "selected";
            }
            ?>
            <option value="<?php echo $row["order_id"]; ?>" <?php echo $selected; ?>>
                Order <?php echo $row["order_id"]; ?> - <?php echo $row["status"]; ?>
            </option>
            <?php
        }
        ?>
    </select>

    <br><br>

    <input type="submit" name="show_amount" value="Show Amount">

    <br><br>

    Amount:
    <input type="text" value="<?php echo $amount; ?>" readonly>

    <br><br>

    Method:
    <select name="method" required>
        <option value="CASH">CASH</option>
        <option value="CARD">CARD</option>
        <option value="OTHER">OTHER</option>
    </select>

    <br><br>

    Payment Status:
    <select name="payment_status" required>
        <option value="PAID">PAID</option>
        <option value="PENDING">PENDING</option>
        <option value="FAILED">FAILED</option>
        <option value="REFUNDED">REFUNDED</option>
    </select>

    <br><br>

    <input type="submit" name="submit" value="Save Payment">
</form>

<br>
<a href="../home.php">Back to Home</a>

<?php
include "../includes/footer.php";
?>