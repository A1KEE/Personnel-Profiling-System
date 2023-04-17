<?php
    require "../db.php";

    $reciever = $_POST['reciever'];
    $sender = "admin@1";
    $msg = $_POST["msg"];
    $date = $_POST["date"];
    $time = $_POST["time"];

    $con->query("INSERT INTO `message`(`sender`, `reciever`, `message`, `date`, `time`) VALUES ('$sender','$reciever','$msg','$date','$time')");
?>