<?php
$servername = "sql309.infinityfree.com";
$username = "if0_40217227";
$password = "hYyeB07tY9R"; // default WAMP password is empty
$database = "if0_40217227_grading_system"; // 👉 change this to your actual DB name

$conn = mysqli_connect($servername, $username, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
 