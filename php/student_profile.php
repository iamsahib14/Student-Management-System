<?php
session_start();

if(!isset($_SESSION['username'])){
    header("location:login.php");
} elseif($_SESSION["usertype"] == 'admin'){
    header("location:login.php");
}

$host = "localhost";
$user= "root";
$password = "";
$db = "schoolproject";

$conn = mysqli_connect($host , $user ,$password , $db); 

$name=$_SESSION['username'];

$sql="SELECT * FROM user WHERE username='$name'";
$result=mysqli_query($conn,$sql);
$info=mysqli_fetch_assoc($result);

if(isset($_POST['update_profile'])){
    $s_email=$_POST['email'];
    $s_phone=$_POST['phone'];
    $s_password=$_POST['password'];

    $sql2="UPDATE user SET email='$s_email',phone='$s_phone',password='$s_password' WHERE username='$name'";

    $result2=mysqli_query($conn,$sql2);

    if($result2){   
        // echo "<div class='alert alert-success' role='alert'>
        //  update successfully;
        // </div>";
       echo " <div class='alert alert-success d-flex align-items-center' role='alert'>
           <svg class='bi flex-shrink-0 me-2' width='24' height='24' role='img' aria-label='Success:'><use xlink:href='#check-circle-fill'/></svg>
           <div>
          update successfully.
        </div>
        </div>";
        
    }
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>admin home</title>
    <?php
    include 'student_css.php';
    ?>
    <style>
       label{
    display: inline-block;
    text-align: right;
    width: 100px;
    padding-top: 10px;
    padding-bottom: 10px;
}
.div_deg{
    background-color: skyblue;
    width: 400px;
    padding-top: 70px;
    padding-bottom: 70px;
    border-radius: 20px;
}
    </style>
</head>
<body>
   <?php
   include 'student_sidebar.php';
   ?>
    
    <div class="content">
        <center>
            <h1>Update Profile</h1>
            <br>
        <form action="#" method="POST">
            <div class="div_deg">
            <!-- <div>
                <label for="">Name</label>
                <input type="text" name="name"
                value="<?php echo "{$info['username']}"?>">
            </div> -->
            <div>
                <label for="">Email</label>
                <input type="email" name="email"
                value="<?php echo "{$info['email']}"?>">
            </div>
            <div>
                <label for="">Phone</label>
                <input type="number" name="phone"
                value="<?php echo "{$info['phone']}"?>">
            </div>
            <div>
                <label for="">Password</label>
                <input type="text" name="password"
                value="<?php echo "{$info['password']}"?>">

            </div>
            <div>
                <input type="submit" class="btn btn-primary" name="update_profile" value="update">
            </div>
            </div>
        </form>
        </center>
    </div>
</body>
</html>