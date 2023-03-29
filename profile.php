<?php
    require "db.php";
    session_start();

    $id = $_POST['id'];

    $q = "SELECT * from profile where email='$id' OR id='$id'";
    $list = $con->query($q);
    $info = $list->fetch_assoc();

    $emailNew = $info['email'];
    
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .profile-img{
            text-align: center;
        }
        .profile-img img{
            width: 300px;
            height: 310px;
            /* border: 2px solid red; */
            padding-bottom: 17px;
        }
        .profile-img .file {
            position: relative;
            overflow: hidden;
            margin-top: -21%;
            width: 90%;
            border: none;
            border-radius: 0;
            font-size: 15px;
            background: #212529b8;
        }
        .profile-img .file .profile-button {
            position: absolute;
            opacity: 0;
            right: 0;
            left: 0;
            margin-inline: auto;
            width: 100%;
            top: 0;
            
        }
        .profile-img .profile-button{
            cursor: pointer;
        } 
        .wrapper{
            background-size: cover;
            background-repeat: no-repeat;
        }


    </style>
</head>
<body style="background: url(https://cdn.pixabay.com/photo/2017/07/01/19/48/background-2462431_960_720.jpg) no-repeat; background-size: cover; background-color: #e5e5e5; background-blend-mode: overlay;">
    <h2 class="text-secondary fw-bold mb-3">Profile <?php if($_SESSION['status'] == 'Admin') echo "| ".$info['name'] ?></h2>

        <!-- get email profile -->
        <input type="hidden" value='<?php echo $info['email'] ?>' id='profileUserEmail'>
        <!--  -->

        <!-- get user email -->
        <input type="hidden" value="<?php echo $emailNew ?>" id='userEmailProfile'>
        <!--  -->

        <!-- Tabs navs -->
    <ul class="nav nav-tabs mb-3" id="ex1" style="font-size: 14px;" role="tablist">
        <li class="nav-item" role="presentation">
            <a class="nav-link active" id="ex1-tab-1" data-mdb-toggle="tab" href="#ex1-tabs-1" role="tab" aria-controls="ex1-tabs-1" aria-selected="true">Personal Information</a>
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
        <!-- <li class="nav-item" role="presentation" id='profileChangePassBtn'>
            <a class="nav-link" id="ex1-tab-4" data-mdb-toggle="tab" href="#ex1-tabs-4" role="tab" aria-controls="ex1-tabs-4" aria-selected="false">Change Password</a>
        </li> -->
        <?php if($_SESSION['status'] == "Admin"){ ?>
            <li class="nav-item" role="presentation" id='profileAwardExpBtn'>
                <a class="nav-link" id="ex1-tab-5" data-mdb-toggle="tab" href="#ex1-tabs-5" role="tab" aria-controls="ex1-tabs-5" aria-selected="false">Rewards and Recognition</a>
            </li>
            <li class="nav-item" role="presentation" id='profileLearningAndDevelopmentButton'>
                <a class="nav-link" id="ex1-tab-6" data-mdb-toggle="tab" href="#ex1-tabs-6" role="tab" aria-controls="ex1-tabs-6" aria-selected="false">Learning and Development</a>
            </li>
        <?php } ?>
    </ul>

    <!-- Tabs content -->
    <div class="tab-content" id="ex1-content">
        <div class="tab-pane fade show active" id="ex1-tabs-1" role="tabpanel" aria-labelledby="ex1-tab-1">
        
        <!-- Personal info -->
        <div class="wrapper d-flex ps-5 align-items-center gap-5 px-3 position-relative" style=" padding-block: 20px 10px; background-color: #e2f8fb">
        
        <!-- <div class="profile-container">
            <p class="profile-title">Change Profile</p>
            <div class="profile-overlay" ></div>
            <div class="profile-button"><button class='btn text-light' data-bs-toggle="modal" data-bs-target="#uploadProfileModal">Upload here</button></div>
        </div> -->
        
        
            <div class="d-flex flex-column gap-2" style="width: 300px;">
                <div class="col-md-4">
                    <div class="profile-img">
                        <!-- <img src="https://cdn.pixabay.com/photo/2016/08/31/11/54/icon-1633249_960_720.png" alt=""> -->
                        <?php if(empty($info['picture'])){ ?>
                            <img src="https://scontent.xx.fbcdn.net/v/t1.15752-9/296344997_586548009673064_9187631585299920607_n.jpg?stp=dst-jpg_p206x206&_nc_cat=108&ccb=1-7&_nc_sid=aee45a&_nc_eui2=AeHAgqD-NN46txOuxTTZ9IBUQMjAV9imIFtAyMBX2KYgW2E6OeEFZVbu6up4jl5fr40qqR8tG-V5VuAQV77jJDE7&_nc_ohc=i72A9GXT7osAX-Gz46l&_nc_ad=z-m&_nc_cid=0&_nc_ht=scontent.xx&oh=03_AdQ2Xiv7KMAW3d4w7QlCA4bu8yhfcigynEHna_EBuvPljw&oe=64262D58" alt="" />
                        <?php }else{ ?>
                            <img src="<?php echo $info['picture'] ?>" alt="" />
                        <?php } ?>
                        <!-- <span class="px-5 pb-1"><i class="fa-solid fa-user fs-1"></i></span>
                        <hr> -->
                        <div class="file btn btn-lg btn-primary" style="width: 300px">
                        <i class="fa-solid fa-rotate me-2"></i>Change Photo
                            <div class="profile-button"><button class='btn text-light w-100' data-bs-toggle="modal" data-bs-target="#uploadProfileModal" id='uploadHereButton' value="<?php echo $info['id'] ?>">Upload here</button></div>
                        </div>
                    </div>
                </div>
                <div class="text-center">
                    <div class="text-dark fw-bold fs-4"><?php echo $info['name'] ?></div>
                    <div class="text-primary "><a href="https://mail.google.com"><?php echo $info['email'] ?></a></div>
                    <span>Employee no.: </span><span class="text-dark fw-bold"><?php echo $info['employeeNo'] ?></span>
                </div>
            </div>
            <!-- <div class="divider"></div> -->

            <div style="max-height: 490px; font-size: 14px">
                <button class='btn btn-primary mb-2 w-25 d-block ms-auto' id="export-btn" value='<?php echo $info['name'] ?>'><i class="fa-solid fa-file-arrow-down me-2"></i>Download PDS</button>

                <div class="card mb-3" style="overflow-y: scroll; width: 680px;">
                    <div class="card-body">
                    <div class="d-flex gap-2">
                            <!-- <div class="col-sm-1"><h6 class="mb-0">Employee no.</h6></div>
                            <div class="col-sm-1 text-secondary">01</div> -->
                            <!-- <h6 class="mb-0">Employee no.</h6>
                            <span class="text-secondary"><?php echo $info['employeeNo'] ?></span> -->
                        </div>
                        <!-- <hr> -->
                        <div class="d-flex gap-4">
                            <div class="d-flex align-items-center gap-2">
                                <h6 class="mb-0 col-15">Fullname:</h6>
                                <span class="text-secondary"><?php echo $info['name'] ?></span>
                            </div>
                            <span style="border-right: 2px solid lightgrey"></span>
                            <div class="d-flex align-items-center gap-2">
                                <h6 class="mb-0">Date of Birth:</h6>
                                <span class=" text-secondary"><?php echo $info['bday'] ?></span>
                            </div>
                        </div>
                        <hr>
                        <div class="d-flex gap-4">
                            <div class="d-flex align-items-center gap-2">
                                <h6 class="mb-0">Place of Birth:</h6>
                                <span class="text-secondary"><?php echo $info['placeBirth'] ?></span>
                            </div>
                            <span style="border-right: 2px solid lightgrey"></span>
                            <div class="d-flex align-items-center gap-2">
                                <h6 class="mb-0">Citizenship:</h6>
                                <span class="col-sm-9 text-secondary"><?php echo $info['citizenship'] ?></span>
                            </div>
                        </div>
                        <hr>
                        <div class="d-flex gap-4">
                            <div class="d-flex align-items-center gap-2 pe-5 me-5">
                                <h6 class="mb-0">Sex:</h6>
                                <span class="text-secondary"><?php echo $info['sex'] ?></span>
                            </div>
                            <span style="border-right: 2px solid lightgrey"></span>
                            <div class="d-flex align-items-center gap-2 ms-2">
                                <h6 class="mb-0">Civil Status:</h6>
                                <span class=" text-secondary"><?php echo $info['civil'] ?></span>
                            </div>
                        </div>
                        <hr>
                        <div class="d-flex gap-4">
                            <div class="d-flex align-items-center gap-2">
                                <h6 class="mb-0">Residential Address:</h6>
                                <span class="text-secondary"><?php echo $info['address'] ?></span>
                            </div>
                            <span style="border-right: 2px solid lightgrey"></span>
                            <div class="d-flex align-items-center gap-2">
                                <h6 class="mb-0">Zip Code:</h6>
                                <span class=" text-secondary"><?php echo $info['zipcode'] ?></span>
                            </div>
                        </div>
                        <hr>
                        <div class="d-flex gap-4">
                            <!-- <div class="d-flex gap-2 align-items-center">
                                <h6 class="mb-0">Deped Email:</h6>
                                <span class="col-sm-9 text-secondary"><?php echo $info['email'] ?></span>
                            </div>
                            <hr>
                            <div class="d-flex gap-2">
                                <h6 class="mb-0">Contact:</h6>
                                <span class="col-sm-9 text-secondary"><?php echo $info['contactNo'] ?></span>
                            </div> -->
                            <!-- <div class="d-flex align-items-center gap-2">
                                <h6 class="mb-0">Deped Email:</h6>
                                <span class="text-secondary"><?php echo $info['email'] ?></span>
                            </div> -->
                            <!-- <span style="border-right: 2px solid lightgrey"></span> -->
                            <div class="d-flex align-items-center gap-2">
                                <h6 class="mb-0">Contact:</h6>
                                <span class=" text-secondary"><?php echo $info['contactNo'] ?></span>
                            </div>
                        </div>
                        <hr>
                        <div class="d-flex gap-4">
                            <!-- <div class="row">
                                <div class="col-sm-3"><h6 class="mb-0">Year as School Head</h6></div>
                                <div class="col-sm-9 text-secondary"><?php echo $info['yearAsSchoolHead'] ?></div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-sm-3"><h6 class="mb-0">Duration year of stay</h6></div>
                                <div class="col-sm-9 text-secondary"><?php echo $info['duration'] ?></div>
                            </div> -->
                            <div class="d-flex align-items-center gap-2">
                                <h6 class="mb-0">Year as School Head:</h6>
                                <span class="text-secondary"><?php echo $info['yearAsSchoolHead'] ?></span>
                            </div>
                            <span style="border-right: 2px solid lightgrey"></span>
                            <div class="d-flex align-items-center gap-2">
                                <h6 class="mb-0">Duration year of stay:</h6>
                                <span class=" text-secondary"><?php echo $info['duration'] ?></span>
                            </div>
                        </div>
                        <hr>
                        <!--
                        <div class="row">
                            <div class="col-sm-3"><h6 class="mb-0">Learners Performance</h6></div>
                            <div class="col-sm-9 text-secondary"><?php echo $info['learnersPerf'] ?></div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-sm-3"><h6 class="mb-0">Teacher Performance</h6></div>
                            <div class="col-sm-9 text-secondary"><?php echo $info['teacherPerf'] ?></div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-sm-3"><h6 class="mb-0">Financial Management</h6></div>
                            <div class="col-sm-9 text-secondary"><?php echo $info['financialMng'] ?></div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-sm-3"><h6 class="mb-0">Complaints</h6></div>
                            <div class="col-sm-9 text-secondary"><?php echo $info['complaints'] ?></div>
                        </div>
                        <hr> -->
                        <!-- <div class="row">
                            <div class="col-sm-3"><h6 class="mb-0">Address</h6></div>
                            <div class="col-sm-9 text-secondary">Bay Area, San Francisco, CA</div>
                        </div>
                        <hr> -->
                        <div class="row">
                            <div class="col-sm-12"><button type="button" class="btn btn-info d-block mx-auto" data-bs-toggle="modal" data-bs-target="#EditUserProfile" id='editProfileBtnDb' value='<?php echo $info['id'] ?>'><i class="fa-solid fa-pen me-2"></i>Edit Personal Information</button></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        </div>
        <div class="tab-pane fade" id="ex1-tabs-2" role="tabpanel" aria-labelledby="ex1-tab-2">
            Tab 2 content
        </div>
        <div class="tab-pane fade" id="ex1-tabs-3" role="tabpanel" aria-labelledby="ex1-tab-3">
            Tab 3 content
        </div>
    </div>

<!-- MDB -->

<table id="my-table" style='position: absolute;left: -1999px;'>
    <?php
        $getPersonalInfo = "SELECT * FROM profile WHERE email='$emailNew'";
        $lPersonalInfo = $con->query($getPersonalInfo);
        $fPersonalInfo = $lPersonalInfo->fetch_assoc();
    ?>
  <thead>
    <tr>
        <th>PERSONAL INFO</th>
    </tr>
    <tr>
      <th>Name</th>
      <th>Birth Day</th>
      <th>Address</th>
      <th>Citizenship</th>
      <th>Place Of Birth</th>
      <th>Civil Status</th>
      <th>Zip Code</th>
      <th>Employee No.</th>
      <th>Deped Email</th>
      <th>School Level</th>
      <th>Contact No.</th>
      <th>Sex</th>
      <th>Year as SchoolHead</th>
      <th>Duration year of stay</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td><?php echo $fPersonalInfo['name'] ?></td>
      <td><?php echo $fPersonalInfo['bday'] ?></td>
      <td><?php echo $fPersonalInfo['address'] ?></td>
      <td><?php echo $fPersonalInfo['citizenship'] ?></td>
      <td><?php echo $fPersonalInfo['placeBirth'] ?></td>
      <td><?php echo $fPersonalInfo['civil'] ?></td>
      <td><?php echo $fPersonalInfo['zipcode'] ?></td>
      <td><?php echo $fPersonalInfo['employeeNo'] ?></td>
      <td><?php echo $fPersonalInfo['email'] ?></td>
      <td><?php echo $fPersonalInfo['school'] ?></td>
      <td><?php echo $fPersonalInfo['contactNo'] ?></td>
      <td><?php echo $fPersonalInfo['sex'] ?></td>
      <td><?php echo $fPersonalInfo['yearAsSchoolHead'] ?></td>
      <td><?php echo $fPersonalInfo['duration'] ?></td>
    </tr>
    <tr></tr>
  </tbody>
  <thead>
    <?php
        $getCivilExcel = "SELECT * FROM civil WHERE email='$emailNew'";
        $lCivilExcel = $con->query($getCivilExcel);
        $fCivilExcel = $lCivilExcel->fetch_assoc();
    ?>
    <tr>
        <th>CIVIL SERVICE ELIGIBILITY</th> 
    </tr>
    <tr>
        <th>Career Service/RA 1080(Board/Bar) Under special Laws/CES/CSEE Barangay Eligibility / Driver License</th>
        <th>Rating (if applicable)</th>
        <th>Date of examination/Conferment</th>
        <th>Place of Examination/Conferment</th>
        <th>Number</th>
        <th>Validity</th>
    </tr>
  </thead>
  <tbody>
    <?php if($lCivilExcel->num_rows){ ?>
        <?php do{ ?>
            <tr>
                <td><?php echo $fCivilExcel['careerService'] ?></td>
                <td><?php echo $fCivilExcel['rating'] ?></td>
                <td><?php echo $fCivilExcel['dateOfExam'] ?></td>
                <td><?php echo $fCivilExcel['licenseNumber'] ?></td>
                <td><?php echo $fCivilExcel['licenseDateOfValidity'] ?></td>
            </tr>
        <?php }while($fCivilExcel = $lCivilExcel->fetch_assoc()) ?>
    <?php } ?>
    <tr></tr>
  </tbody>
  <thead>
    <?php
        $getWorkExpExcel = "SELECT * FROM work WHERE email='$emailNew'";
        $lWorkExpExcel = $con->query($getWorkExpExcel);
        $fWorkExpExcel = $lWorkExpExcel->fetch_assoc();
    ?>
    <tr>
        <th>WORK EXPERIENCE</th>
    </tr>
    <tr>
        <th>FROM</th>
        <th>TO</th>
        <th>POSITION CATEGORY</th>
        <th>Position Title (Write in full/ Do not abbreviate)</th>
        <th>Department/Agency/Office/Company (Write in full/ Do not abbreviate)</th>
        <th>MOTH SALARY</th>
        <th>SALARY/JOB/PAY GRADE</th>
        <th>STATUS OF APPOINTMENT</th>
        <th>GOV'T SERVICE(Y/N)</th>
    </tr>
  </thead>
  <tbody>
    <?php if($lWorkExpExcel->num_rows){ ?>
        <?php do{ ?>
            <tr>
                <td><?php echo $fWorkExpExcel['dateFrom'] ?></td>
                <td><?php echo $fWorkExpExcel['dateTo'] ?></td>
                <td><?php echo $fWorkExpExcel['positionLvl'] ?></td>
                <td><?php echo $fWorkExpExcel['title'] ?></td>
                <td><?php echo $fWorkExpExcel['department'] ?></td>
                <td><?php echo $fWorkExpExcel['monthSalary'] ?></td>
                <td><?php echo $fWorkExpExcel['salary'] ?></td>
                <td><?php echo $fWorkExpExcel['statusApointment'] ?></td>
                <td><?php echo $fWorkExpExcel['govService'] ?></td>
            </tr>
        <?php }while($fWorkExpExcel = $lWorkExpExcel->fetch_assoc()) ?>
    <?php } ?>
    <tr></tr>
  </tbody>

  <thead>
    <?php
        $getAwardExcel = "SELECT * FROM award WHERE email='$emailNew'";
        $lAwardExcel = $con->query($getAwardExcel);
        $fAwardExcel = $lAwardExcel->fetch_assoc();
    ?>
    <tr>
        <th>REWARDS</th>
    </tr>
    <tr>
        <th>TITLE OF AWARD</th>
        <th>LEVEL OF AWARD</th>
        <th>CERTIFICATE ISSUE DATE</th>
    </tr>
  </thead>
  <tbody>
    <?php if($lAwardExcel->num_rows){ ?>
        <?php do{ ?>
            <tr>
                <td><?php echo $fAwardExcel['title'] ?></td>
                <td><?php echo $fAwardExcel['lvl'] ?></td>
                <td><?php echo $fAwardExcel['date'] ?></td>
            </tr>
        <?php }while($fAwardExcel = $lAwardExcel->fetch_assoc()) ?>
    <?php } ?>
    <tr></tr>
  </tbody>

  <thead>
    <?php
        $getLearningExcel = "SELECT * FROM learning WHERE email='$emailNew'";
        $lLearningExcel = $con->query($getLearningExcel);
        $fLearningExcel = $lLearningExcel->fetch_assoc();
    ?>
    <tr>
        <th>LEARNING AND DEVELOPMENT</th>
    </tr>
    <tr>
        <th>Title of Learning and Development Intervention/Training Program (Write in full)</th>
        <th>FROM</th>
        <th>TO</th>
        <th>NUMBER OF HOURS</th>
        <th>Type of LD (Managerial/supervisory/technical/etc)</th>
        <th>Conducted/Sponsored by (Write in full)</th>
    </tr>
  </thead>
  <tbody>
    <?php if($lLearningExcel->num_rows){ ?>
        <?php do{ ?>
            <tr>
                <td><?php echo $fLearningExcel['title'] ?></td>
                <td><?php echo $fLearningExcel['dateFrom'] ?></td>
                <td><?php echo $fLearningExcel['dateTo'] ?></td>
                <td><?php echo $fLearningExcel['hours'] ?></td>
                <td><?php echo $fLearningExcel['typeOfLd'] ?></td>
                <td><?php echo $fLearningExcel['conducted'] ?></td>
            </tr>
        <?php }while($fLearningExcel = $lLearningExcel->fetch_assoc()) ?>
    <?php } ?>
    <tr></tr>
  </tbody>

</table>


</body>
</html>