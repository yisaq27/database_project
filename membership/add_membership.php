<?php
include "../config/database.php";
include "../includes/header.php";

$customers = mysqli_query($connection, "SELECT * FROM customer ORDER BY first_name");
$plans = mysqli_query($connection, "SELECT * FROM membership_plan ORDER BY plan_name");

if (isset($_POST["submit"])) {
    $customer_id = $_POST["customer_id"];
    $plan_id = $_POST["plan_id"];
    $start_date = $_POST["start_date"];
    $end_date = $_POST["end_date"];
    $status = $_POST["status"];

    $sql = "INSERT INTO membership_subscription (customer_id, plan_id, start_date, end_date, status)
            VALUES ('$customer_id', '$plan_id', '$start_date', '$end_date', '$status')";

    if (mysqli_query($connection, $sql)) {
        echo "Membership added successfully!";
    } else {
        echo "Could not add membership.";
    }
}
?>

<h3>Add Membership</h3>

<form method="POST">
    Customer:
    <select name="customer_id" required>
        <option value="">Select Customer</option>
        <?php while ($row = mysqli_fetch_assoc($customers)) { ?>
            <option value="<?php echo $row["customer_id"]; ?>">
                <?php echo $row["first_name"] . " " . $row["last_name"]; ?>
            </option>
        <?php } ?>
    </select>
    <br><br>

    Plan:
    <select name="plan_id" required>
        <option value="">Select Plan</option>
        <?php while ($row = mysqli_fetch_assoc($plans)) { ?>
            <option value="<?php echo $row["plan_id"]; ?>">
                <?php echo $row["plan_name"]; ?>
            </option>
        <?php } ?>
    </select>
    <br><br>

    Start Date:
    <input type="date" name="start_date" required>
    <br><br>

    End Date:
    <input type="date" name="end_date" required>
    <br><br>

    Status:
    <select name="status" required>
        <option value="ACTIVE">ACTIVE</option>
        <option value="EXPIRED">EXPIRED</option>
        <option value="CANCELLED">CANCELLED</option>
    </select>
    <br><br>

    <input type="submit" name="submit" value="Add Membership">
</form>

<br>
<a href="membership_list.php">Membership List</a> |
<a href="../home.php">Back to Home</a>

<?php
include "../includes/footer.php";
?>