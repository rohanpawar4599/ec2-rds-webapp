<?php
$servername = "YOUR_RDS_ENDPOINT";
$username   = "admin";
$password   = "YOUR_DB_PASSWORD";
$dbname     = "webappdb";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

// Query data
$sql = "SELECT id, name, email FROM users";
$result = $conn->query($sql);

echo "<h2>EC2 to RDS Connection Successful</h2>";

if ($result->num_rows > 0) {
    echo "<table border='1' cellpadding='8'>";
    echo "<tr><th>ID</th><th>Name</th><th>Email</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['name']}</td>
                <td>{$row['email']}</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "No records found.";
}

$conn->close();
?>
