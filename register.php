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
<div class="card mx-auto p-4 shadow" style="width: 400px; ">
    <div class="card-body">
        <form class="needs-validation" novalidate method="post" action="profile.php">
            <H3 class="text-center">Registration Form</H3>
            <br>
            <p class="text-muted text-center">Create your account</p><br>
            <div class="mb-3">
                <label class="form-label" for="inputEmail">First Name:</label>
                <input type="text" class="form-control" name="firstname" id="firstname" required>
                <div class="invalid-feedback">Please enter your First Name .</div>
            </div>
            <div class="mb-3">
                <label class="form-label" for="inputEmail">Last Name:</label>
                <input type="text" class="form-control" name="lastname" id="lastname" required>
                <div class="invalid-feedback">Please enter your Last Name .</div>
            </div>
            <div class="mb-3">
                <label class="form-label" for="inputEmail">Email</label>
                <input type="email" class="form-control" name="email" id="email" required>
                <div class="invalid-feedback">Please enter a valid email address.</div>
            </div>
            <div class="mb-3">
                <label class="form-label" for="inputcontact">Contact Number:</label>
                <input type="tel" class="form-control" name="contactnum" id="contactnum" required>
                <div class="invalid-feedback">Please enter your Contact Number</div>
            </div>
            <div class="mb-3">
                <label class="form-label" for="inputPassword">Age:</label>
                <input type="number" class="form-control" name="age" id="age" required>
            </div>
            <hr>

            <button type="submit" class="btn btn-warning d-block mx-auto">Register</button>
        </form>
    </div>
</div>
</div>
</body>
</html>
