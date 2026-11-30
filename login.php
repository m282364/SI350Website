<?php
session_start();
require_once 'user_storage.php';

$name = trim($_POST['Username'] ?? '');
$pwd = $_POST['Password'] ?? '';

$mistakes = [];

if (empty($name)) {
    $mistakes[] = "Username";
}
if (empty($pwd)) {
    $mistakes[] = "pwd";
}

if (empty($mistakes)) {
    $users = getUsersSafe();

    if (isset($users[$name]) && password_verify($pwd, $users[$name]['password'])) {
        // Block accounts that an admin has disabled
        if (!empty($users[$name]['disabled'])) {
            header("Location: loginpage.php");
            exit;
        }

        $_SESSION['Username'] = $name;
        $_SESSION['LoggedIn'] = true;
        $_SESSION['Role'] = $users[$name]['role'] ?? 'member';

        if ($_SESSION['Role'] === 'admin') {
            header("Location: admin.php");
        } else {
            header("Location: index.php");
        }
        exit;
    } else {
        header("Location: loginpage.php");
        exit;
    }
} else {
    echo "You are missing the following data in your login: <br>";
    foreach ($mistakes as $key) {
        if ($key == "pwd") {
            echo "Password<br>";
        } else {
            echo $key . "<br>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<body>
  <a href="/~m282364/SI350/SI350Website/loginpage.php">Try logging in again</a> |
  <a href="/~m282364/SI350/SI350Website/index.php">Go back to homepage</a>
</body>
</html>
