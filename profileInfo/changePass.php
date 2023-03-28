<?php
    require "../db.php";
    session_start();

    $id = $_POST['id'];

    $q = "SELECT * from profile where email='$id' OR id='$id'";
    $list = $con->query($q);
    $info = $list->fetch_assoc();

    $emailNew = $info['email'];

    $getUserInfo = "SELECT * FROM users WHERE email='$emailNew'";
    $listUserInfo = $con->query($getUserInfo);
    $userFetch = $listUserInfo->fetch_assoc();
    
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body style="background: url(https://cdn.pixabay.com/photo/2017/07/01/19/48/background-2462431_960_720.jpg) no-repeat; background-size: cover; background-color: #e5e5e5; background-blend-mode: overlay;">
    <!-- <h2 class="text-secondary fw-bold mb-3">Profile <?php if($_SESSION['status'] == 'Admin') echo "| ".$info['name'] ?></h2> -->

        <!-- get email profile -->
        <input type="hidden" value='<?php echo $info['email'] ?>' id='profileUserEmail'>
        <!--  -->

        <!-- get user email -->
        <input type="hidden" value="<?php echo $emailNew ?>" id='userEmailProfile'>
        <!--  -->

        <!-- Tabs navs -->
    <!-- <ul class="nav nav-tabs mb-3" id="ex1" style="font-size: 14px;" role="tablist">
        <li class="nav-item" role="presentation" id='profileProfileButton'>
            <a class="nav-link" id="ex1-tab-1" data-mdb-toggle="tab" href="#ex1-tabs-1" role="tab" aria-controls="ex1-tabs-1" aria-selected="true">Personal Information</a>
        </li>
        <li class="nav-item" role="presentation" id='profileEducationButton'>
            <a class="nav-link" id="ex1-tab-2" data-mdb-toggle="tab" href="#ex1-tabs-2" role="tab" aria-controls="ex1-tabs-2" aria-selected="false">Educational Background</a>
        </li>
        <li class="nav-item" role="presentation" id='profileCivilButton'>
            <a class="nav-link" id="ex1-tab-3" data-mdb-toggle="tab" href="#ex1-tabs-3" role="tab" aria-controls="ex1-tabs-3" aria-selected="false">Civil Service Eligibility</a>
        </li>
        <li class="nav-item" role="presentation" id='profileWorkExpBtn'>
            <a class="nav-link" id="ex1-tab-4" data-mdb-toggle="tab" href="#ex1-tabs-4" role="tab" aria-controls="ex1-tabs-4" aria-selected="false">Work Experience</a>
        </li>
        <li class="nav-item" role="presentation" id='profileChangePassBtn'>
            <a class="nav-link active" id="ex1-tab-4" data-mdb-toggle="tab" href="#ex1-tabs-4" role="tab" aria-controls="ex1-tabs-4" aria-selected="false">Change Password</a>
        </li>
        <?php if($_SESSION['status'] == "Admin"){ ?>
            <li class="nav-item" role="presentation" id='profileAwardExpBtn'>
                <a class="nav-link" id="ex1-tab-5" data-mdb-toggle="tab" href="#ex1-tabs-5" role="tab" aria-controls="ex1-tabs-5" aria-selected="false">Rewards and Recognition</a>
            </li>
            <li class="nav-item" role="presentation" id='profileLearningAndDevelopmentButton'>
                <a class="nav-link" id="ex1-tab-6" data-mdb-toggle="tab" href="#ex1-tabs-6" role="tab" aria-controls="ex1-tabs-6" aria-selected="false">Learning and Development</a>
            </li>
        <?php } ?>
    </ul> -->


    <div>
        <div class="input-group mb-3">
            <span class="input-group-text" id="basic-addon1">Email</span>
            <input type="text" class="form-control" value="<?php echo $emailNew ?>" aria-label="Username" aria-describedby="basic-addon1" disabled>
        </div>
        <div class="input-group mb-3">
            <span class="input-group-text" id="basic-addon1">Password</span>
            <input type="text" class="form-control" value="<?php echo $userFetch['pass'] ?>" aria-label="Username" aria-describedby="basic-addon1" disabled>
        </div>
        <div class="input-group mb-3">
            <span class="input-group-text" id="basic-addon1">New Password</span>
            <input type="text" class="form-control" aria-label="Username" aria-describedby="basic-addon1" id="npass">
        </div>
        <div class="input-group mb-3">
            <span class="input-group-text" id="basic-addon1">Confirm New Password</span>
            <input type="text" class="form-control" aria-label="Username" aria-describedby="basic-addon1" id="cnpass">
        </div>
        <!-- <button class="btn btn-primary" id="npassBtn" >SAVE</button> -->
    </div>


</body>
</html>