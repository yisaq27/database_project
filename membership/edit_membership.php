<?php
include "../config/database.php";
include "../includes/header.php";

if (!isset($_GET["subscription_id"])) {
    echo "Subscription ID missing.";
    include "../includes/footer.php";
    exit;
}

$subscription_id = $_GET["subscription_id"];

$query = mysqli_query($connection, "
    SELECT * FROM membership_subscription
    WHERE subscription_id = $subscription_id
");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "Membership not found.";
    include "../includes/footer.php";
    exit;
}

$customers = mysqli_query($connection, "SELECT * FROM customer ORDER BY first_name");
$plans = mysqli_query($connection, "SELECT * FROM membership_plan ORDER BY plan_name");

if (isset($_POST["submit"])) {
    $customer_id = $_POST["customer_id"];
    $plan_id = $_POST["plan_id"];
    $start_date = $_POST["start_date"];
    $end_date = $_POST["end_date"];
    $status = $_POST["status"];

    $sql = "UPDATE membership_subscription
            SET customer_id = '$customer_id',
                plan_id = '$plan_id',
                start_date = '$start_date',
                end_date = '$end_date',
                status = '$status'
            WHERE subscription_id = $subscription_id";

    if (mysqli_query($connection, $sql)) {
        echo "Membership updated successfully!";
        echo "<meta http-equiv='refresh' content='1;url=membership_list.php'>";
        include "../includes/footer.php";
        exit;
    } else {
        echo "Could not update membership.";
    }
}
?>

<h3>Edit Membership</h3>

<form method="POST">
    Customer:
    <select name="customer_id" required>
        <?php while ($row = mysqli_fetch_assoc($customers)) { ?>
            <option value="<?php echo $row["customer_id"]; ?>" <?php if ($data["customer_id"] == $row["customer_id"]) echo "selected"; ?>>
                <?php echo $row["first_name"] . " " . $row["last_name"]; ?>
            </option>
        <?php } ?>
    </select>
    <br><br>

    Plan:
    <select name="plan_id" required>
        <?php while ($row = mysqli_fetch_assoc($plans)) { ?>
            <option value="<?php echo $row["plan_id"]; ?>" <?php if ($data["plan_id"] == $row["plan_id"]) echo "selected"; ?>>
                <?php echo $row["plan_name"]; ?>
            </option>
        <?php } ?>
    </select>
    <br><br>

    Start Date:
    <input type="date" name="start_date" value="<?php echo $data["start_date"]; ?>" required>
    <br><br>

    End Date:
    <input type="date" name="end_date" value="<?php echo $data["end_date"]; ?>" required>
    <br><br>

    Status:
    <select name="status" required>
        <option value="ACTIVE" <?php if ($data["status"] == "ACTIVE") echo "selected"; ?>>ACTIVE</option>
        <option value="EXPIRED" <?php if ($data["status"] == "EXPIRED") echo "selected"; ?>>EXPIRED</option>
        <option value="CANCELLED" <?php if ($data["status"] == "CANCELLED") echo "selected"; ?>>CANCELLED</option>
    </select>
    <br><br>

    <input type="submit" name="submit" value="Update Membership">
</form>

<br>
<a href="membership_list.php">Back</a>

<?php
include "../includes/footer.php";
?>