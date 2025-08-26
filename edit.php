<?php
include("guard.php");
include("config.php");
include("header.php");

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM employees WHERE id=$id");
$employee = $result->fetch_assoc();

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $position = $_POST['position'];
    $salary = $_POST['salary'];

    $sql = "UPDATE employees SET 
                name='$name', email='$email', position='$position', salary='$salary' 
            WHERE id=$id";
    if ($conn->query($sql)) {
        header("Location: dashboard.php");
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<h2>Edit Employee</h2>
<form method="post">
    <input type="text" name="name" value="<?= $employee['name'] ?>" required><br>
    <input type="email" name="email" value="<?= $employee['email'] ?>" required><br>
    <input type="text" name="position" value="<?= $employee['position'] ?>" required><br>
    <input type="number" step="0.01" name="salary" value="<?= $employee['salary'] ?>" required><br>
    <button type="submit" name="update">Update</button>
</form>

<?php include("footer.php"); ?>