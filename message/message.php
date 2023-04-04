<?php
    require "../db.php";

    $user = $_POST['user'];

    $query = "SELECT * FROM message WHERE sender='$user' OR reciever='$user' ";
    $list = $con->query($query);
    $fetch = $list->fetch_assoc();
    // reciever
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php if($list->num_rows){ ?>
        <?php do{ ?>

            <?php if($fetch['sender'] == "admin@1"){ ?>

                <p><?php echo $fetch['message'] ?></p>

            <?php }else{ ?>

                <p style='text-align:right'><?php echo $fetch['message'] ?></p>

            <?php } ?>
        <?php }while($fetch = $list->fetch_assoc()) ?>
    <?php }else{ ?>
        <p>No chat</p>
    <?php } ?>


    <input type="hidden" value='<?php echo $user ?>' id='senderEmailMsg'>
    <input type="text" id='inputMessage'>
    <button id="sendMsgBtn">Send</button>
</body>
</html>