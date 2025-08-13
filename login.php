<?php
session_start();
$conn = new mysqli("localhost", "root", "", "fitness_db");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        if ($user['role'] == 'admin') {
            $_SESSION['userID'] = $user['userID'];
            $_SESSION['role'] = 'admin';
            header("Location: admin_dashboard.php");
        } else {
            $_SESSION['userID'] = $user['userID'];
            $_SESSION['role'] = 'user';
            header("Location: user_dashboard.php");
        }
    } else {
        echo "Invalid credentials.";
    }
}
?>
<link rel="stylesheet" href="style.css">

<form method="post" action="">
    <input type="email" name="email" placeholder="Email" required /><br>
    <input type="password" name="password" placeholder="Password" required /><br>
    <button type="submit">Login</button>
</form>
