<?php
$conn = new mysqli("localhost", "root", "", "jobportal");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

<?php
include 'db.php';
?>
<?php
$result = $conn->query("SELECT * FROM jobs LIMIT 1");
$row = $result->fetch_assoc();
?>
