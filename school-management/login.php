<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
require __DIR__ . "/config/db.php";

$error = "";

if (isset($_POST['login'])) {

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $db->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {

        if (password_verify($password, $user['password'])) {

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            switch ($user['role']) {
                case "Admin":
                    header("Location: admin_dashboard.php");
                    break;

                case "Teacher":
                    header("Location: teacher_dashboard.php");
                    break;

                case "Accountant":
                    header("Location: accountant_dashboard.php");
                    break;

                default:
                    $error = "Unknown user role.";
            }

            exit();

        } else {
            $error = "Incorrect password.";
        }

    } else {
        $error = "User not found.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>School Management Login</title>
</head>
<body>

<h2>Login</h2>

<form method="post">
    <p>
        <input type="text" name="username" placeholder="Username" required>
    </p>

    <p>
        <input type="password" name="password" placeholder="Password" required>
    </p>

    <p>
        <button type="submit" name="login">Login</button>
    </p>
</form>

<?php
if ($error != "") {
    echo "<p style='color:red;'>$error</p>";
}
?>

</body>
</html>