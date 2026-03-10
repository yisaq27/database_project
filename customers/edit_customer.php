<?php
include "../config/database.php";
include "../includes/header.php";

if (!isset($_GET["customer_id"])) {
    echo "Customer ID missing.";
    include "../includes/footer.php";
    exit;
}

$customer_id = $_GET["customer_id"];

$query = mysqli_query($connection, "SELECT * FROM customer WHERE customer_id = $customer_id");
$customer = mysqli_fetch_assoc($query);

if (!$customer) {
    echo "Customer not found.";
    include "../includes/footer.php";
    exit;
}

if (isset($_POST["submit"])) {
    $first_name = $_POST["first_name"];
    $last_name = $_POST["last_name"];
    $phone = $_POST["phone"];

    $check = mysqli_query($connection, "
        SELECT * FROM customer
        WHERE phone = '$phone' AND customer_id != $customer_id
    ");

    if (mysqli_num_rows($check) > 0) {
        echo "Phone number already exists.";
    } else {
        $sql = "UPDATE customer
                SET first_name = '$first_name',
                    last_name = '$last_name',
                    phone = '$phone'
                WHERE customer_id = $customer_id";

        if (mysqli_query($connection, $sql)) {
            echo "Customer updated successfully!";
            echo "<meta http-equiv='refresh' content='1;url=search_customer.php'>";
            include "../includes/footer.php";
            exit;
        } else {
            echo "Could not update customer.";
        }
    }
}
?>

<h3>Edit Customer</h3>

<form method="POST">
    First Name:
    <input type="text" name="first_name" value="<?php echo $customer["first_name"]; ?>" required>
    <br><br>

    Last Name:
    <input type="text" name="last_name" value="<?php echo $customer["last_name"]; ?>" required>
    <br><br>

    Phone:
    <input type="text" name="phone" value="<?php echo $customer["phone"]; ?>" required>
    <br><br>

    <input type="submit" name="submit" value="Update Customer">
</form>

<br>
<a href="search_customer.php">Back</a>

<?php
include "../includes/footer.php";
?>