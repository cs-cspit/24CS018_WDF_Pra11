<?php
include 'db_connect.php';
$search = "";
if (isset($_GET['search'])) $search = $_GET['search'];
$sql = "SELECT * FROM students WHERE name LIKE '%$search%'";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
<title>Student Records</title>
</head>
<body>
<h2>Student Records</h2>
<form method="GET">
<input type="text" name="search" placeholder="Search by name" value="<?php echo $search; ?>">
<input type="submit" value="Search">
</form>
<a href="add_student.php">Add New Student</a>
<table border="1" cellpadding="8" cellspacing="0">
<tr><th>ID</th><th>Name</th><th>Age</th><th>Course</th><th>Action</th></tr>
<?php
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['name']}</td>
        <td>{$row['age']}</td>
        <td>{$row['course']}</td>
        <td><a href='delete_student.php?id={$row['id']}'>Delete</a></td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='5'>No Records Found</td></tr>";
}
?>
</table>
</body>
</html>
