<?php

error_reporting(0);
session_start();
$host = "localhost";
$user= "root";
$password = "";
$db = "schoolproject";

$conn = mysqli_connect($host , $user ,$password , $db); 

if($conn->connect_error){
    die("Connect Failed:".$conn->connect_error);
}

if($_SERVER["REQUEST_METHOD"]=="POST"){
    $name = $_POST['username'];
    $pass = $_POST['password'];

    $sql = "select * from user where username= '".$name."'AND password='".$pass."'";
    $result=mysqli_query($conn,$sql);
    $row = mysqli_fetch_array($result);

    if($row["usertype"]=="student"){
        $_SESSION['username'] = $name;
        $_SESSION['usertype'] ="student";
        header("location:studenthome.php");
    } 
    elseif($row["usertype"]=="admin"){
         $_SESSION['username'] = $name;
         $_SESSION["usertype"] = "admin";
        header("location:adminhome.php");
    } else {
        
        $message =  "username and password do not match.";
        $_SESSION["loginMessage"] =$message;
        header("location:login.php");
    }
}

?>