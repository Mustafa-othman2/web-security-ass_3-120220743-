<?php
$conn = new mysqli("localhost", "root", "", "test_db");
if ($conn->connect_error) {
    die("Connection failed");
}

if (isset($_POST['search'])) {

    $name = $_POST['username'];

    // Prepared Statement 
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $name);
    $stmt->execute();

    $result = $stmt->get_result();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>SQL Injection Assignment</title>
</head>
<body>

<form method="post">
    <input type="text" name="username" placeholder="Enter username">
    <button type="submit" name="search">Search</button>
</form>

<br>

<?php
if (isset($result)) {

    if ($result->num_rows > 0) {

        echo "Search Result:<br>";

        while ($row = $result->fetch_assoc()) {
            echo "Username: " . $row['username'] . "<br>";
        }

    } else {
        echo "No result found";
    }
}
?>

</body>
</html>
