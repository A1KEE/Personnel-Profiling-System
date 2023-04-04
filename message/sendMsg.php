<?php
    require "../db.php";

    $sender = $_POST['sender'];
    $reciever = "admin@1";
    $msg = $_POST["msg"];

    $con->query("INSERT INTO `message`(`sender`, `reciever`, `message`) VALUES ('$sender','$reciever','$msg')");
?>