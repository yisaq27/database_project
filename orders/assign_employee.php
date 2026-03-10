<?php
include "../config/database.php";
include "../includes/header.php";

$message = "";
$order_id_selected = "";
$estimated_time = "";

if (isset($_GET["order_id"])) {
    $order_id_selected = $_GET["order_id"];
}

if (isset($_POST["show_time"])) {
    $order_id_selected = $_POST["order_id"];
}

if ($order_id_selected != "") {
    $time_query = mysqli_query($connection, "
        SELECT SUM(s.duration_minutes) AS total_time
        FROM order_service os
        JOIN service s ON os.service_id = s.service_id
        WHERE os.order_id = $order_id_selected
    ");

    $time_row = mysqli_fetch_assoc($time_query);
    $estimated_time = $time_row["total_time"];
}

$orders = mysqli_query($connection, "SELECT * FROM wash_order ORDER BY order_id DESC");
$employees = mysqli_query($connection, "SELECT * FROM employee ORDER BY first_name");

if (isset($_POST["submit"])) {

    $order_id = $_POST["order_id"];
    $employee_id = $_POST["employee_id"];

    $check = mysqli_query($connection, "
        SELECT * FROM order_employee
        WHERE order_id = $order_id AND employee_id = $employee_id
    ");

    if (mysqli_num_rows($check) > 0) {
        $message = "This employee is already assigned to this order.";
        $order_id_selected = $order_id;

        $time_query = mysqli_query($connection, "
            SELECT SUM(s.duration_minutes) AS total_time
            FROM order_service os
            JOIN service s ON os.service_id = s.service_id
            WHERE os.order_id = $order_id_selected
        ");

        $time_row = mysqli_fetch_assoc($time_query);
        $estimated_time = $time_row["total_time"];

    } else {

        $sql = "INSERT INTO order_employee (order_id, employee_id)
                VALUES ('$order_id', '$employee_id')";

        if (mysqli_query($connection, $sql)) {
            header("Location: make_payment.php?order_id=$order_id");
            exit;
        } else {
            $message = "Could not assign employee.";
            $order_id_selected = $order_id;

            $time_query = mysqli_query($connection, "
                SELECT SUM(s.duration_minutes) AS total_time
                FROM order_service os
                JOIN service s ON os.service_id = s.service_id
                WHERE os.order_id = $order_id_selected
            ");

            $time_row = mysqli_fetch_assoc($time_query);
            $estimated_time = $time_row["total_time"];
        }
    }
}
?>

<h3>Assign Employee</h3>

<?php
if ($message != "") {
    echo "<p>$message</p>";
}
?>

<form method="POST">
    Order:
    <select name="order_id" required>
        <option value="">Select Order</option>
        <?php while ($row = mysqli_fetch_assoc($orders)) { ?>
            <option value="<?php echo $row["order_id"]; ?>" <?php if ($order_id_selected == $row["order_id"]) echo "selected"; ?>>
                Order <?php echo $row["order_id"]; ?> - <?php echo $row["status"]; ?>
            </option>
        <?php } ?>
    </select>

    <input type="submit" name="show_time" value="Show Time">

    <br><br>

    <?php
    if ($estimated_time != "" && $estimated_time != null) {
        echo "<p><b>Estimated wash time: " . $estimated_time . " minutes</b></p>";
    } else if ($order_id_selected != "") {
        echo "<p><b>Estimated wash time: 0 minutes</b></p>";
    }
    ?>

    Employee:
    <select name="employee_id" required>
        <option value="">Select Employee</option>
        <?php while ($row = mysqli_fetch_assoc($employees)) { ?>
            <option value="<?php echo $row["employee_id"]; ?>">
                <?php echo $row["first_name"] . " " . $row["last_name"]; ?>
            </option>
        <?php } ?>
    </select>

    <br><br>

    <input type="submit" name="submit" value="Assign Employee">
</form>

<br>
<a href="../home.php">Back to Home</a>

<?php
include "../includes/footer.php";
?>