<?php
include "../config/database.php";
include "../includes/header.php";

$message = "";

if (!isset($_GET["vehicle_id"])) {
    echo "Vehicle ID missing.";
    include "../includes/footer.php";
    exit;
}

$vehicle_id = $_GET["vehicle_id"];

$vehicle_query = mysqli_query($connection, "SELECT * FROM vehicle WHERE vehicle_id = $vehicle_id");
$vehicle = mysqli_fetch_assoc($vehicle_query);

$customers = mysqli_query($connection, "SELECT * FROM customer ORDER BY first_name");

if (isset($_POST["submit"])) {
    $plate_number = $_POST["plate_number"];
    $brand = $_POST["brand"];
    $model = $_POST["model"];
    $vehicle_type = $_POST["vehicle_type"];
    $customer_id = $_POST["customer_id"];

    $check = mysqli_query($connection, "SELECT * FROM vehicle WHERE plate_number = '$plate_number' AND vehicle_id != $vehicle_id");

    if (mysqli_num_rows($check) > 0) {
        $message = "Vehicle plate already exists.";
    } else {
        $sql = "UPDATE vehicle
                SET plate_number='$plate_number',
                    brand='$brand',
                    model='$model',
                    vehicle_type='$vehicle_type',
                    customer_id='$customer_id'
                WHERE vehicle_id=$vehicle_id";

        if (mysqli_query($connection, $sql)) {
            echo "Vehicle updated successfully!";
            echo "<meta http-equiv='refresh' content='1;url=vehicle_list.php'>";
            include "../includes/footer.php";
            exit;
        } else {
            $message = "Could not update vehicle.";
        }
    }
}
?>

<h3>Edit Vehicle</h3>

<?php if ($message != "") echo $message; ?>

<form method="POST">
    Plate Number:
    <input type="text" name="plate_number" value="<?php echo $vehicle["plate_number"]; ?>" required>
    <br><br>

    Brand:
    <input type="text" name="brand" value="<?php echo $vehicle["brand"]; ?>" required>
    <br><br>

    Model:
    <input type="text" name="model" value="<?php echo $vehicle["model"]; ?>" required>
    <br><br>

    Vehicle Type:
    <input type="text" name="vehicle_type" value="<?php echo $vehicle["vehicle_type"]; ?>" required>
    <br><br>

    Customer:
    <select name="customer_id" required>
        <?php while ($row = mysqli_fetch_assoc($customers)) { ?>
            <option value="<?php echo $row["customer_id"]; ?>" <?php if ($vehicle["customer_id"] == $row["customer_id"]) echo "selected"; ?>>
                <?php echo $row["first_name"] . " " . $row["last_name"]; ?>
            </option>
        <?php } ?>
    </select>

    <br><br>
    <input type="submit" name="submit" value="Update Vehicle">
</form>

<br>
<a href="vehicle_list.php">Back to Vehicle List</a>

<?php
include "../includes/footer.php";
?>