<?php
    require "../db.php";

    $sender = $_POST['sender'];
    $reciever = "admin@1";
    $msg = $_POST["msg"];
    $date = $_POST["date"];
    $time = $_POST["time"];

    // $con->query("INSERT INTO `message`(`sender`, `reciever`, `message`) VALUES ('$sender','$reciever','$msg')");
    $con->query("INSERT INTO `message`(`sender`, `reciever`, `message`, `date`, `time`) VALUES ('$sender','$reciever','$msg','$date','$time')");

?>