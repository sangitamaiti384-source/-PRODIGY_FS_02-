<?php
include("guard.php"); 
include("config.php");
include("header.php");

$sql = "SELECT * FROM employees ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<h2>Employee Dashboard</h2>
<a href="create.php">➕ Add New Employee</a> | 
<a href="logout.php">🚪 Logout</a>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Position</th>
        <th>Salary</th>
        <th>Created At</th>
        <th>Actions</th>
    </tr>
    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['name'] ?></td>
        <td><?= $row['email'] ?></td>
        <td><?= $row['position'] ?></td>
        <td><?= $row['salary'] ?></td>
        <td><?= $row['created_at'] ?></td>
        <td>
            <a href="edit.php?id=<?= $row['id'] ?>">✏ Edit</a> | 
            <a href="delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Are you sure?')">🗑 Delete</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<?php include("footer.php"); ?>