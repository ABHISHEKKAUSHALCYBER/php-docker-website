
<?php
$dbuser = "admin";
$dbpass = "admin123";
$host = "db";
$db = "hostel";

$mysqli = new mysqli($host, $dbuser, $dbpass, $db);

if ($mysqli->connect_error) {
    die("Database Connection Failed: " . $mysqli->connect_error);
}

echo "Database Connected Successfully!";

?>

