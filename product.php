<?php
include("guard.php");
include("config.php");
?>
<?php include("header.php"); ?>
<h2>Employee List</h2>
<a href="create.php">Add Employee</a>
<table border="1" cellpadding="10" width="100%">
    <tr>
        <th>ID</th><th>Name</th><th>Email</th><th>Position</th><th>Salary</th><th>Action</th>
    </tr>
    <?php
    $result = $conn->query("SELECT * FROM employees");
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['name']}</td>
            <td>{$row['email']}</td>
            <td>{$row['position']}</td>
            <td>{$row['salary']}</td>
            <td>
                <a href='edit.php?id={$row['id']}'>Edit</a> |
                <a href='delete.php?id={$row['id']}'>Delete</a>
            </td>
        </tr>";
    }
    ?>
</table>
<?php include("footer.php"); ?>