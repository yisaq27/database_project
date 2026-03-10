<?php
include "../config/database.php";
include "../includes/header.php";

mysqli_query($connection, "
    UPDATE membership_subscription
    SET status = 'EXPIRED'
    WHERE status = 'ACTIVE' AND end_date < CURDATE()
");

$sql = "SELECT membership_subscription.*, customer.first_name, customer.last_name, membership_plan.plan_name
        FROM membership_subscription
        JOIN customer ON membership_subscription.customer_id = customer.customer_id
        JOIN membership_plan ON membership_subscription.plan_id = membership_plan.plan_id
        ORDER BY membership_subscription.subscription_id DESC";

$result = mysqli_query($connection, $sql);
?>

<h3>Membership List</h3>

<table border="1" cellpadding="6">
    <tr>
        <th>ID</th>
        <th>Customer</th>
        <th>Plan</th>
        <th>Start Date</th>
        <th>End Date</th>
        <th>Status</th>
        <th>Edit</th>
        <th>Delete</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?php echo $row["subscription_id"]; ?></td>
        <td><?php echo $row["first_name"] . " " . $row["last_name"]; ?></td>
        <td><?php echo $row["plan_name"]; ?></td>
        <td><?php echo $row["start_date"]; ?></td>
        <td><?php echo $row["end_date"]; ?></td>
        <td><?php echo $row["status"]; ?></td>
        <td>
            <a href="edit_membership.php?subscription_id=<?php echo $row["subscription_id"]; ?>">
                Edit
            </a>
        </td>
        <td>
    <a href="delete_membership.php?subscription_id=<?php echo $row["subscription_id"]; ?>">
        Delete
    </a>
</td>
    </tr>
    <?php } ?>
</table>

<br>
<a href="add_membership.php">Add Membership</a> |
<a href="../home.php">Back to Home</a>

<?php
include "../includes/footer.php";
?>