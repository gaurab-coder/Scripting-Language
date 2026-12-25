<?php
session_start();

// Logout
if (isset($_GET['logout'])) {

    session_unset();
    session_destroy();

    header("Location: login.php");
    exit();
}

// Login
if (isset($_POST['login'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username == "admin" && $password == "12345") {

        $_SESSION['username'] = $username;

        header("Location: home.php");
        exit();

    } else {
        $error = "Try Again!";
    }
}
?>

<html>
<head>
    <title>Login Page</title>
</head>
<body>

    <h2>Login Form</h2>

    <form method="POST">

        Username:
        <input type="text" name="username" required>
        <br><br>

        Password:
        <input type="password" name="password" required>
        <br><br>

        <input type="submit" name="login" value="Login">

    </form>

    <p style="color:red;">
        <?php echo $error ?? ""; ?>
    </p>

</body>
</html>