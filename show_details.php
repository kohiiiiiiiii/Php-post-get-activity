<?php
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container p-4">
<div class="card d-block mx-auto p-4 shadow" style="width: 500px;">
    <div class="card-body">
        <?php if (isset($_SESSION['firstname']) && isset($_SESSION['lastname']) && isset($_SESSION['email']) && isset($_SESSION['contactnum']) && isset($_SESSION['age'])): ?>
            <H3 class="text-center">User Details</H3>
            <br>
            <div class="mb-3">
                <p>Firstname: <?= $_SESSION['firstname']; ?></p>
            </div>
            <div class="mb-3">
                <p>Lastname: <?= $_SESSION['lastname']; ?></p>
            </div>
            <div class="mb-3">
                <p>Email: <?= $_SESSION['email']; ?></p>
            </div>
            <div class="mb-3">
                <p>ContactNumber: <?= $_SESSION['contactnum']; ?></p>
            </div>
            <div class="mb-3">
                <p>Age: <?= $_SESSION['age']; ?></p>
            </div>
            <?php endif; ?>
            <a href="register.php" class="btn btn-warning d-block mx-auto">Go back <?php session_unset(); session_destroy();?></a>
    </div>
</div>
</div>
</body>
</html>