<?php
include "../config/database.php";
include "../includes/header.php";

if (isset($_POST["submit"])) {
    $service_name = $_POST["service_name"];
    $base_price = $_POST["base_price"];
    $duration_minutes = $_POST["duration_minutes"];

    $check = mysqli_query($connection, "SELECT * FROM service WHERE service_name = '$service_name'");

    if (mysqli_num_rows($check) > 0) {
        echo "Service already exists.";
    } else {
        $sql = "INSERT INTO service (service_name, base_price, duration_minutes)
                VALUES ('$service_name', '$base_price', '$duration_minutes')";

        if (mysqli_query($connection, $sql)) {
            echo "Service added successfully!";
        } else {
            echo "Could not add service.";
        }
    }
}
?>

<h3>Add Service</h3>

<form method="POST">
    Service Name:
    <input type="text" name="service_name" required>
    <br><br>

    Base Price:
    <input type="text" name="base_price" required>
    <br><br>

    Duration Minutes:
    <input type="number" name="duration_minutes" required>
    <br><br>

    <input type="submit" name="submit" value="Add Service">
</form>

<br>
<a href="service_list.php">Service List</a> |
<a href="../home.php">Back to Home</a>

<?php
include "../includes/footer.php";
?>