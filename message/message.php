<?php
    require "../db.php";
    session_start();

    $user = $_POST['user'];

    $query = "SELECT * FROM message WHERE sender='$user' OR reciever='$user' ";
    $list = $con->query($query);
    $fetch = $list->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <title>Document</title>
</head>
<body>
    <!-- get user -->
    <input type="hidden" value='<?php echo $user ?>' id='senderEmailMsg'>

    <div>
        <!-- <?php
            $getAllMessage = "SELECT * FROM message WHERE sender='$user' OR reciever='$user'";
            $lMessage = $con->query($getAllMessage);
            $fetch = $lMessage->fetch_assoc();
        ?> -->
        <h6><?php echo $user ?></h6>
         <?php if($_SESSION['status'] == 'Admin'){ ?>
            <h1>admin</h1>
            <?php if($list->num_rows){ ?>
                <?php do{ ?>
                    <?php if($fetch['sender'] == "admin@1"){ ?>
                            <div class='d-flex justify-content-end' >
                                <div>                                                       
                                    <div title='<?php echo $fetch['date'] ?> <?php echo $fetch['time'] ?>' class='pt-3 px-2 me-2 text-light' style='word-wrap:break-word; width:150px; background-color:#1e90ff ; margin: 10px 0; padding: 10px; border-radius:5px; filter: drop-shadow(5px 3px 1px #A3A3A3);'><?php echo $fetch['message'] ?></div>
                                    <!-- <p><?php echo $fetch['date'] ?> <?php echo $fetch['time'] ?></p> -->
                                </div>
                            </div>
                        <?php }else{ ?>
                            <div class='d-flex justify-content-start'>
                                <div>                                
                                    <div title='<?php echo $fetch['date'] ?> <?php echo $fetch['time'] ?>' class='pt-3 px-2 me-2 text-light' style='word-wrap:break-word; width:150px; background-color:#A3A3A3; margin: 10px 0; padding: 10px; border-radius:5px; filter: drop-shadow(5px 3px 1px #A3A3A3);'>
                                    <?php echo $fetch['message'] ?></div>
                                    <!-- <p><?php echo $fetch['date'] ?> <?php echo $fetch['time'] ?></p> -->
                                </div>
                            </div>
                    <?php } ?>
                <?php }while($fetch = $list->fetch_assoc()) ?>

            <?php }else{ ?>
                <p class="text-center my-5 text-secondary h5">No chat</p>
            <?php } ?>
         <?php }else{?>
            <?php if($list->num_rows){ ?>
                <h1>client</h1>
                <?php do{ ?>
                    <?php if($fetch['sender'] == $user){ ?>
                            <div class='d-flex justify-content-end' >
                                <div>                                                       
                                    <div title='<?php echo $fetch['date'] ?> <?php echo $fetch['time'] ?>' class='pt-3 px-2 me-2 text-light' style='word-wrap:break-word; width:150px; background-color:#1e90ff; margin: 10px 0; padding: 10px; border-radius:5px; filter: drop-shadow(5px 3px 1px #A3A3A3);'><?php echo $fetch['message'] ?></div>
                                    <!-- <p><?php echo $fetch['date'] ?> <?php echo $fetch['time'] ?></p> -->
                                </div>
                            </div>
                        <?php }else{ ?>
                            <div class='d-flex justify-content-start'>
                                <div>                                
                                    <div title='<?php echo $fetch['date'] ?> <?php echo $fetch['time'] ?>' class='pt-3 px-2 me-2 text-light' style='word-wrap:break-word; width:150px; background-color:#A3A3A3; margin: 10px 0; padding: 10px; border-radius:5px; filter: drop-shadow(5px 3px 1px #A3A3A3);'>
                                    <?php echo $fetch['message'] ?></div>
                                    <!-- <p><?php echo $fetch['date'] ?> <?php echo $fetch['time'] ?></p> -->
                                </div>
                            </div>
                    <?php } ?>
                <?php }while($fetch = $list->fetch_assoc()) ?>

            <?php }else{ ?>
                <p class="text-center my-5 text-secondary h5">No chat</p>
            <?php } ?>
         <?php }?>
    </div>


    <div class='d-flex align-items-center'>
        <textarea class='pt-1 px-2 me-2' id="inputMessage" style='border-radius:15px ;width: 90%; resize: none; outline: none' placeholder='Type New Message...'></textarea>
        <button class='btn btn-primary' id='sendMsgBtn'><i class="fa-solid fa-paper-plane"></i></button>
    </div>
</body>
</html>