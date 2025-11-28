<?php
session_start();

if(!isset($_SESSION['username'])){
    header("location:login.php");
} elseif($_SESSION["usertype"] == 'student'){
    header("location:login.php");
}

$host = "localhost";
$username = "root";
$password = "";
$db = "schoolproject";

$conn = mysqli_connect($host , $username , $password , $db);

if($conn->connect_error){
    die ("Connection failed".$conn->connect_error);
}

if(isset($_POST['add_student']))
    {
        $username =$_POST['name'];
        $user_phone =$_POST['phone'];
        $user_email =$_POST['email'];
        $user_password =$_POST['password'];
        $usertype = "student";

        $check = "SELECT * FROM user WHERE username = '$username'";
        $check_user = mysqli_query($conn , $check);
        $row_count = mysqli_num_rows($check_user);

        if($row_count==1){
            echo "username already exist! please try to another name ."; 
        }
        else{

        $sql = "INSERT INTO user(username , phone , email , usertype , password) VALUES('$username' , '$user_phone' ,'$user_email' ,' $usertype', ' $user_password'  )";

        $result = mysqli_query($conn , $sql);

        if($result){
               echo "data uploaded successfully";
            
        } else{
            echo "failed";
        }
        }
    }
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>admin home</title>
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
    <link rel="stylesheet" href="add_student.css">
    <?php
    include 'admin_css.php';
    ?>
<body>
    <?php
  include 'admin_sidebar.php';
  
  ?>
   

    <div class="content">
        <center>
        <h1>Add Student Details </h1>

        <div class="div_deg">
            <form action="#" method="POST">
                <div>
                    <label for="">Username</label>
                    <input type="text" name="name">
                </div>
                 <div>
                    <label for="">Phone</label>
                    <input type="text" name="phone">
                </div>
                 <div>
                    <label for="">Email</label>
                    <input type="email" name="email">
                </div>
                 <div>
                    <label for="">Password</label>
                    <input type="text" name="password">
                </div>
                <br>
                 <div>
                    <input type="submit" class="btn btn-primary" name="add_student" value ="Add Student">
                </div>
            </form>
        </div>
        </center>
    </div>
</body>
</html>