<?php

$message = "";

// Create Cookie
if (isset($_POST['create'])) {

    $name = trim($_POST['student_name']);

    if (!empty($name)) {
        setcookie("student", $name, time() + 3600, "/");

        header("Location: cookie.php?status=created");
        exit;
    } else {
        $message = "Please enter student name!";
    }
}

// Retrieve Cookie
if (isset($_POST['retrieve'])) {

    if (isset($_COOKIE['student'])) {
        $message = "Cookie Value: " . htmlspecialchars($_COOKIE['student']);
    } else {
        $message = "Cookie not found!";
    }
}

// Delete Cookie
if (isset($_POST['delete'])) {

    setcookie("student", "", time() - 3600, "/");

    header("Location: cookie.php?status=deleted");
    exit;
}

// Display status message
if (isset($_GET['status'])) {

    if ($_GET['status'] == "created") {
        $message = "Cookie created successfully!";
    } elseif ($_GET['status'] == "deleted") {
        $message = "Cookie deleted successfully!";
    }

}

?>

<!DOCTYPE html>
<html>
<head>
    <title>PHP Cookie Management</title>
</head>
<body>

    <h2>PHP Cookie Management</h2>

    <form method="POST">

        Enter Student Name:
        <input type="text" name="student_name">

        <br><br>

        <button type="submit" name="create">
            Create Cookie
        </button>

        <button type="submit" name="retrieve">
            Retrieve Cookie
        </button>

        <button type="submit" name="delete">
            Delete Cookie
        </button>

    </form>

    <br>

    <?php
        echo $message;
    ?>

</body>
</html>