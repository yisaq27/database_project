<?php
include "../config/database.php";
include "../includes/header.php";

$customer_id = "";

if (isset($_GET["customer_id"])) {
    $customer_id = $_GET["customer_id"];
}

if (isset($_POST["submit"])) {

    $plate_number = $_POST["plate_number"];
    $brand = $_POST["brand"];
    $model = $_POST["model"];
    $vehicle_type = $_POST["vehicle_type"];
    $customer_id = $_POST["customer_id"];

    $check = "SELECT * FROM vehicle WHERE plate_number = '$plate_number'";
    $result = mysqli_query($connection, $check);

    if (mysqli_num_rows($result) > 0) {
        echo "Vehicle already exists.";
    } else {
        $sql = "INSERT INTO vehicle (plate_number, brand, model, vehicle_type, customer_id)
                VALUES ('$plate_number', '$brand', '$model', '$vehicle_type', '$customer_id')";

        if (mysqli_query($connection, $sql)) {
            header("Location: ../orders/create_order.php?customer_id=$customer_id");
            exit;
        } else {
            echo "Could not add vehicle.";
        }
    }
}

$customers = mysqli_query($connection, "SELECT * FROM customer ORDER BY first_name");
?>

<h3>Add Vehicle</h3>

<form method="POST">
    Plate Number:
    <input type="text" name="plate_number" required>
    <br><br>

    Brand:
    <input type="text" name="brand" required>
    <br><br>

    Model:
    <input type="text" name="model" required>
    <br><br>

    Vehicle Type:
    <input type="text" name="vehicle_type" required>
    <br><br>

    Customer:
    <select name="customer_id" required>
        <option value="">Select Customer</option>

        <?php
        while ($row = mysqli_fetch_assoc($customers)) {
        ?>
            <option value="<?php echo $row["customer_id"]; ?>" <?php if ($customer_id == $row["customer_id"]) echo "selected"; ?>>
                <?php echo $row["first_name"] . " " . $row["last_name"] . " - " . $row["phone"]; ?>
            </option>
        <?php
        }
        ?>
    </select>

    <br><br>

    <input type="submit" name="submit" value="Add Vehicle">
</form>

<br>
<a href="../home.php">Back to Home</a>

<?php
include "../includes/footer.php";
?>