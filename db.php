<?php
//koneksi ke database
$host = 'localhost';
$db = 'bengkel';
$user = 'root';
$pass = '';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}