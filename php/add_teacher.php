<?php
session_start();

if(!isset($_SESSION['username'])){
    header("location:login.php");
} elseif($_SESSION["usertype"] == 'student'){
    header("location:login.php");
}
$host = "localhost";
$user= "root";
$password = "";
$db = "schoolproject";

$conn = mysqli_connect($host , $user ,$password , $db); 

if(isset($_POST['add_teacher'])){
    $t_name=$_POST['name'];
    $t_description=$_POST['description'];
    $file=$_FILES['image']['name'];

    $dst="./img/".$file;
    $dst_db="img/".$file;

    move_uploaded_file($_FILES['image']['tmp_name'],$dst);

    $sql="INSERT INTO teacher (name,description,image) VALUES ('$t_name',' $t_description',' $dst_db') ";

    $result=mysqli_query($conn , $sql);

    if($result){
        header('location:add_teacher.php');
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
    include 'admin_css.php';
    ?>
    <style>
          label{
    display: inline-block;
    text-align: right;
    width: 110px;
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
<body>
    <?php
  include 'admin_sidebar.php';
  
  ?>
   

    <div class="content">
        <center>
        <h1>Add Teacher</h1>
        <br>
        <div class="div_deg">
            <form action="#" method="POST" enctype="multipart/form-data">
                <div>
                    <label for="">Teacher Name</label>
                    <input type="text" name="name">
                </div>
                <br>
                <div>
                    <label for="">Description</label>
                    <textarea name="description" id=""></textarea>
                </div>
                <br>
                <div>
                    <label for="">Image</label>
                    <input type="file" name="image">
                </div>
                <br>
                <div>
                    <input type="submit" class="btn btn-primary" name="add_teacher" value="Add Teacher">
                </div>
            </form>
        </div>
        </center>
    </div>
</body>
</html>