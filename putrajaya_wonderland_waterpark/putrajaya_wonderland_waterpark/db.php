<?php
$conn = mysqli_connect ("localhost", "root", "", "putrajaya_wonderland");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>