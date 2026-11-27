<?php
include 'db.php';

$id = (int) ($_GET['id'] ?? 0);
$message = '';

if (isset($_POST['update'])) {
    $name       = trim($_POST['name'] ?? '');
    $email      = trim($_POST['email'] ?? '');
    $department = trim($_POST['department'] ?? '');

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Please enter a name and a valid email.';
    } else {
        $stmt = mysqli_prepare($conn,
            "UPDATE students SET name = ?, email = ?, department = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "sssi", $name, $email, $department, $id);
        mysqli_stmt_execute($stmt);
        $message = 'Student updated successfully.';
    }
}

$stmt = mysqli_prepare($conn, "SELECT name, email, department FROM students WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$row) {
    die('Student not found. <a href="index.php">Back to list</a>');
}
?>

<h2>Edit Student</h2>
<?php if ($message) { echo '<p>' . e($message) . '</p>'; } ?>
<form method="POST">

Name:
<input type="text" name="name" value="<?php echo e($row['name']); ?>" required>

<br><br>

Email:
<input type="email" name="email" value="<?php echo e($row['email']); ?>" required>

<br><br>

Department:
<input type="text" name="department" value="<?php echo e($row['department']); ?>">

<br><br>

<button name="update">Update</button>

</form>

<a href="index.php">Back to list</a>
