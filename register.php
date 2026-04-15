<?php
require_once "db.php";

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

$email  = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
$role = trim($_POST['role']);

$sql = "INSERT INTO users (email, password, role) VALUES (?, ?, ?)";

$stmt = $conn->prepare($sql);

$stmt->bind_param("sss", $email, $password, $role);

if ($stmt->execute()) {
    echo "<script>
            alert('Berhasil!');
            location.href = 'login_form.php';
        </script>";
}   else {
    echo "Error: " . $stmt->error;
}