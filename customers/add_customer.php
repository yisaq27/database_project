<?php
include "../config/database.php";
include "../includes/header.php";

if (isset($_POST["submit"])) {

    $first_name = $_POST["first_name"];
    $last_name = $_POST["last_name"];
    $phone = $_POST["phone"];

    $check = "SELECT * FROM customer WHERE phone = '$phone'";
    $result = mysqli_query($connection, $check);

    if (mysqli_num_rows($result) > 0) {
        echo "Customer already exists.";
    } else {
        $sql = "INSERT INTO customer (first_name, last_name, phone)
                VALUES ('$first_name', '$last_name', '$phone')";

       if (mysqli_query($connection, $sql)) {

    $customer_id = mysqli_insert_id($connection);

    header("Location: ../vehicles/add_vehicle.php?customer_id=$customer_id");
    exit;

} else {
    echo "Could not add customer.";
}
    }
}
?>

<h3>Add Customer</h3>

<form method="POST">
    First Name:
    <input type="text" name="first_name" required>
    <br><br>

    Last Name:
    <input type="text" name="last_name" required>
    <br><br>

    Phone:
    <input type="text" name="phone" required>
    <br><br>

    <input type="submit" name="submit" value="Add Customer">
</form>

<br>
<a href="search_customer.php">Back to Search</a> |
<a href="../home.php">Back to Home</a>

<?php
include "../includes/footer.php";
?>