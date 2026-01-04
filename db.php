<?php
$conn = mysqli_connect("localhost", "root", "", "primary_school");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>

