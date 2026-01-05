<?php
require_once __DIR__ . '/app/Models/User.php';
    $message = null;
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = new User();

    $status = $user->register($_POST['name'], $_POST['email'], $_POST['password']);

    if ($status) {
        header('location:register.php?success=1');
        exit();
    } else {
        header('location:register.php?error=1');
        exit();
    }
}
    if (isset($_GET['success'])) $message = "Register successfully";
    if (isset($_GET['error'])) $message = "Registration failed";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register form</title>
</head>

<body>
    <form action="register.php" method="POST">
        <label>NAME: </label>
        <input type="text" name="name" placeholder="enter your name">
        <label>Email: </label>
        <input type="text" name="email" placeholder="enter your email">
        <label>Password: </label>
        <input type="text" name="password" placeholder="enter your password">

        <button type="submit">register</button>
        <?php if ($message): ?>
            <h3><?= htmlspecialchars($message) ?></h3>
        <?php endif; ?>
    </form>
</body>

</html>