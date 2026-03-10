<?php
include "../config/database.php";
include "../includes/header.php";

if (isset($_POST["submit"])) {
    $first_name = $_POST["first_name"];
    $last_name = $_POST["last_name"];
    $phone = $_POST["phone"];

    $sql = "INSERT INTO employee (first_name, last_name, phone)
            VALUES ('$first_name', '$last_name', '$phone')";

    if (mysqli_query($connection, $sql)) {
        echo "Employee added successfully!";
    } else {
        echo "Could not add employee.";
    }
}
?>

<h3>Add Employee</h3>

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

    <input type="submit" name="submit" value="Add Employee">
</form>

<br>
<a href="employee_list.php">Employee List</a> |
<a href="../home.php">Back to Home</a>

<?php
include "../includes/footer.php";
?>