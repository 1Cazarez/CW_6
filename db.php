<?php
// db.php — Include this file at the top of every CRUD script
$host = "localhost";
$user = "jcazarez1";
$pass = "jcazarez1";
$db   = "jcazarez1";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("DB Error: " . $conn->connect_error);
}
// $conn is now available in any file that requires this