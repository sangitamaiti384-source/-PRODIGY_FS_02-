<?php
include("guard.php");
include("config.php");
include("header.php");

if (isset($_POST['create'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $position = $_POST['position'];
    $salary = $_POST['salary'];

    $sql = "INSERT INTO employees (name, email, position, salary) 
            VALUES ('$name', '$email', '$position', '$salary')";
    if ($conn->query($sql)) {
        header("Location: dashboard.php");
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<h2>Add Employee</h2>
<form method="post">
    <input type="text" name="name" placeholder="Full Name" required><br>
    <input type="email" name="email" placeholder="Email" required><br>
    <input type="text" name="position" placeholder="Position" required><br>
    <input type="number" step="0.01" name="salary" placeholder="Salary" required><br>
    <button type="submit" name="create">Save</button>
</form>

<?php include("footer.php"); ?>