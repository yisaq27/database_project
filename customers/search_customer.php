<?php
include "../config/database.php";
include "../includes/header.php";

$keyword = "";
$result = null;
$count = 0;

if (isset($_GET["keyword"])) {
    $keyword = $_GET["keyword"];

    $sql = "SELECT customer_id, first_name, last_name, phone
            FROM customer
            WHERE first_name LIKE '%$keyword%'
               OR last_name LIKE '%$keyword%'
               OR phone LIKE '%$keyword%'
            ORDER BY last_name, first_name";

    $result = mysqli_query($connection, $sql);
    $count = mysqli_num_rows($result);
}
?>

<h3>Search Customer</h3>

<form method="GET">
    Search (name or phone):
    <input type="text" name="keyword" value="<?php echo $keyword; ?>" required>
    <input type="submit" value="Search">
</form>

<br>

<?php if ($result) { ?>

    <?php if ($count == 0) { ?>
        <p>No customer found.</p>
        <a href="add_customer.php">Add New Customer</a>
    <?php } else { ?>

        <table border="1" cellpadding="6">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Phone</th>
                <th>Details</th>
          </tr>

            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?php echo $row["customer_id"]; ?></td>
                    <td><?php echo $row["last_name"] . " " . $row["first_name"]; ?></td>
                    <td><?php echo $row["phone"]; ?></td>
                    <td>
                        <a href="customer_details.php?customer_id=<?php echo $row["customer_id"]; ?>">View</a>
                    </td>
                </tr>
            <?php } ?>
        </table>

    <?php } ?>

<?php } ?>

<?php
include "../includes/footer.php";
?>