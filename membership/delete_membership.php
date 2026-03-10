<?php
include "../config/database.php";

if (isset($_GET["subscription_id"])) {
    $subscription_id = $_GET["subscription_id"];

    mysqli_query($connection, "
        DELETE FROM membership_subscription
        WHERE subscription_id = $subscription_id
    ");
}

header("Location: membership_list.php");
exit;
?>