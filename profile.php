<?php
session_start();

    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $email = $_POST['email'];
    $contactnum = $_POST['contactnum'];
    $age = $_POST['age'];

    $_SESSION['firstname'] = $firstname;
    $_SESSION['lastname'] = $lastname;
    $_SESSION['email'] = $email;
    $_SESSION['contactnum'] = $contactnum;
    $_SESSION['age'] = $age;

    header("Location: show_details.php");
    exit();  
?>  