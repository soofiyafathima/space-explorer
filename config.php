<?php
$conn = new mysqli("localhost", "root", "", "space_explorer");

if ($conn->connect_error) {
    die("Connection failed");
}
?>