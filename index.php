<?php
include 'db.php';

$result = mysqli_query($conn, "SELECT id, name, email, registration_no, department FROM students ORDER BY id DESC");
?>

<h2>Student List</h2>

<a href="add.php">Add Student</a>

<table border="1" cellpadding="10">
<tr>
    <th>Name</th>
    <th>Email</th>
    <th>Registration No</th>
    <th>Department</th>
    <th>Action</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>

<tr>
    <td><?php echo e($row['name']); ?></td>
    <td><?php echo e($row['email']); ?></td>
    <td><?php echo e($row['registration_no']); ?></td>
    <td><?php echo e($row['department']); ?></td>
    <td>
        <a href="edit.php?id=<?php echo (int) $row['id']; ?>">Edit</a>
        <a href="delete.php?id=<?php echo (int) $row['id']; ?>"
           onclick="return confirm('Delete this student?');">Delete</a>
    </td>
</tr>

<?php } ?>

</table>
