<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Web Task</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Insert Data</h2>
<form method="post" action="index.php">
    Name: <input type="text" name="name" required>
    Age: <input type="number" name="age" required>
    <input type="submit" name="submit" value="Submit">
</form>

<?php
// إدخال البيانات
if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $age = $_POST['age'];
    $status = 0;
    $conn->query("INSERT INTO users (name, age, status) VALUES ('$name', '$age', '$status')");
}
?>

<h2>Records</h2>
<table border="1">
    <tr>
        <th>ID</th><th>Name</th><th>Age</th><th>Status</th><th>Action</th>
    </tr>

    <?php
    $result = $conn->query("SELECT * FROM users");
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['name']}</td>
            <td>{$row['age']}</td>
            <td>{$row['status']}</td>
            <td><a href='toggle.php?id={$row['id']}&status={$row['status']}'>Toggle</a></td>
        </tr>";
    }
    ?>
</table>

</body>
</html>