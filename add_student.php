<?php
include 'db_connect.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $age = $_POST['age'];
    $course = $_POST['course'];
    $sql = "INSERT INTO students (name, age, course) VALUES ('$name', '$age', '$course')";
    $conn->query($sql);
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head><title>Add Student</title></head>
<body>
<h2>Add Student</h2>
<form method="POST">
Name: <input type="text" name="name" required><br><br>
Age: <input type="number" name="age" required><br><br>
Course: <input type="text" name="course" required><br><br>
<input type="submit" value="Add Student">
</form>
<a href="index.php">Back to List</a>
</body>
</html>
