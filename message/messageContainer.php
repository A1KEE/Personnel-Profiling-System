<?php
    require "../db.php";

    $q = "SELECT * FROM `profile` ORDER BY name ASC";

    $list = $con->query($q);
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
    <h1 class="mt-5">Message</h1>

    <div style="height: 73vh; overflow-y: scroll">
        <table class='table text-center table-striped'>
            <thead class='bg-primary text-light sticky-top'>
                <tr>
                    <th>School Head</th>
                    <th>Employee No.</th>
                    <th>Deped Email</th>
                    <th>Contact No.</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if($list->num_rows){ ?>
                    <?php do{ ?>
                        <tr>
                        
                            <td><?php echo $fetch['name'] ?></td>
                            <td><?php echo $fetch['employeeNo'] ?></td>
                            <td><?php echo $fetch['email'] ?></td>
                            <td><?php echo $fetch['contactNo'] ?></td>

                            <!-- <td><?php echo $fetch['name'] ?></td>
                            <td><?php echo $fetch['contact_person'] ?></td> -->
                            <td>
                                <?php
                                    $school_head = $fetch['name'];
                                    $getUnreadMsg = "SELECT * FROM `message` WHERE sender='$school_head' AND msgRead='unread'";
                                    $lMsg = $con->query($getUnreadMsg);

                                ?>
                                <button class='btn btn-success' title="Send Message" data-bs-toggle="modal" data-bs-target="#modalMessage" value='<?php echo $fetch['email'] ?>' id='messageBtnView'><i class="fa-solid fa-envelope text-light"></i>

                                    
                                    <?php 

                                        if($lMsg->num_rows){
                                            echo $lMsg->num_rows;
                                        }
                                    
                                    ?>     
                                                          
                                </button>
                            </td>
                        </tr>
                    <?php }while($fetch = $list->fetch_assoc()) ?>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>