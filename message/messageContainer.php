<?php
    require "../db.php";

    $query = "SELECT * FROM profile";
    $list = $con->query($query);
    $fetch = $list->fetch_assoc();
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
    <table class='table text-center'>
        <thead>
            <tr>
                <th>User Emails</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php do{ ?>
                <tr>
                    <td><?php echo $fetch['email'] ?></td>
                    <td>
                        <button class='btn btn-info' data-bs-toggle="modal" data-bs-target="#modalMessage" value='<?php echo $fetch['email'] ?>' id='messageBtnView'>Message</button>
                    </td>
                </tr>
            <?php }while($fetch = $list->fetch_assoc()) ?>
        </tbody>
    </table>
</body>
</html>