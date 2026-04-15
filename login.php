<?php
require_once "db.php";

$email  = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $row = $result->fetch_assoc();

    if (password_verify($password, $row['password'])) {
        echo "<script>
        alert('Berhasil!');
        location.href = 'homepage.php';
    </script>";
    } else {
        echo "<script>
        alert('Password salah!')
        location.href = 'login_form.php';
        </script>";
    }
} else {
    echo "Email tidak ditemukan";
}

$stmt->close();
$conn->close();