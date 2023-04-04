<?php
    require "../db.php";

    $reciever = $_POST['reciever'];
    $sender = "admin@1";
    $msg = $_POST["msg"];

    $con->query("INSERT INTO `message`(`sender`, `reciever`, `message`) VALUES ('$sender','$reciever','$msg')");
?>