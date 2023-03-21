<?php
    require "../db.php";

    $pass = $_POST['pass'];
    $email = $_POST['email'];

    $q = "UPDATE `users` SET `pass`='$pass' WHERE email='$email'";

    $con->query($q)
?>