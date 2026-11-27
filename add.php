<?php
include 'db.php';

$message = '';

if (isset($_POST['submit'])) {
    $name  = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $reg   = trim($_POST['registration_no'] ?? '');
    $dept  = trim($_POST['department'] ?? '');

    if ($name === '' || $reg === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Please enter a name, a valid email and a registration number.';
    } else {
        $stmt = mysqli_prepare($conn,
            "INSERT INTO students (name, email, registration_no, department) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssss", $name, $email, $reg, $dept);
        mysqli_stmt_execute($stmt);
        $message = 'Student added successfully.';
    }
}
?>

<h2>Add Student</h2>
<?php if ($message) { echo '<p>' . e($message) . '</p>'; } ?>
<form method="POST">

    Name:
    <input type="text" name="name" required><br><br>
    Email:
    <input type="email" name="email" required><br><br>

    Registration No:
    <input type="text" name="registration_no" required><br><br>
    Department:
    <input type="text" name="department"><br><br>
    <button name="submit">Add Student</button>

</form>

<a href="index.php">Back to list</a>
