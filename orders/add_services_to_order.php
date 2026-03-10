<?php
include "../config/database.php";
include "../includes/header.php";

$message = "";

$order_id_selected = "";
if (isset($_GET["order_id"])) {
    $order_id_selected = $_GET["order_id"];
}

/* Load orders */
$orders = mysqli_query($connection, "SELECT order_id, status FROM wash_order ORDER BY order_id DESC");

/* Load services */
$services = mysqli_query($connection, "SELECT service_id, service_name, base_price FROM service ORDER BY service_name");

if (isset($_POST["submit"])) {

    $order_id = $_POST["order_id"];

    if (!isset($_POST["service_id"])) {
        $message = "Please select at least one service.";
    } else {

        $added_any = false;

        foreach ($_POST["service_id"] as $service_id) {

            // simple duplicate check (order_id + service_id)
            $check = mysqli_query($connection, "
                SELECT * FROM order_service
                WHERE order_id = $order_id AND service_id = $service_id
            ");

            if (mysqli_num_rows($check) > 0) {
                $message = "Some selected services were already added to this order.";
            } else {
                mysqli_query($connection, "
                    INSERT INTO order_service (order_id, service_id)
                    VALUES ($order_id, $service_id)
                ");
                $added_any = true;
            }
        }

        if ($added_any) {
            echo "<p>Services added successfully. Redirecting to assign employees...</p>";
            echo "<meta http-equiv='refresh' content='1;url=assign_employee.php?order_id=$order_id'>";
            include "../includes/footer.php";
            exit;
        }

        if ($message == "") {
            $message = "No new services were added.";
        }
    }

    // keep dropdown selected after submit
    $order_id_selected = $order_id;
}
?>

<h3>Add Services to Order</h3>

<?php if ($message != "") { ?>
    <p><?php echo $message; ?></p>
<?php } ?>

<form method="POST">
    Order:
    <select name="order_id" required>
        <option value="">-- Select Order --</option>

        <?php
        while ($o = mysqli_fetch_assoc($orders)) {
            $oid = $o["order_id"];
            $label = "Order " . $oid . " (" . $o["status"] . ")";

            $selected = "";
            if ($order_id_selected != "" && $order_id_selected == $oid) {
                $selected = "selected";
            }

            echo "<option value='$oid' $selected>$label</option>";
        }
        ?>
    </select>

    <br><br>

    Services:<br><br>

    <?php
    while ($s = mysqli_fetch_assoc($services)) {
        $sid = $s["service_id"];
        $name = $s["service_name"];
        $price = $s["base_price"];

        echo "<input type='checkbox' name='service_id[]' value='$sid'> $name (Base €$price)<br><br>";
    }
    ?>

    <input type="submit" name="submit" value="Add Services">
</form>

<br>
<a href="../home.php">Home</a> |
<a href="view_orders.php">View Orders</a>

<?php
include "../includes/footer.php";
?>