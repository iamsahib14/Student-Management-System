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

$conn =mysqli_connect($host , $username ,$password ,$db);

if($conn->connect_error){           
    die ("conection failed".$conn->connect_error);

    $sql = "SELECT * FROM user WHERE usertype='student'";

    $result = mysqli_query($conn , $sql);
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>admin home</title>
    <style>
        .table_th{
            padding: 20px;
            font-size: 20px;
        }
        .table_td{
            padding: 20px;
            font-size: 20px;
            background-color: skyblue;
            color: white;
        }
    </style>
    
    <?php
    include 'admin_css.php';
    ?>
<body>
    <?php
  include 'admin_sidebar.php';
  
  ?>
   

    <div class="content">
        <h1>Student Data.</h1>

        <table border="1px solid">
            <tr>
                <th class="table_th">Username</th>
                <th class="table_th">Phone</th>
                <th class="table_th">Email</th>
                <th class="table_th">Password</th>
            </tr>
            <?php
            //  while($info=$result->fetch_assoc()) 
            while($info = mysqli_fetch_assoc($result)) 
            {

            ?>
            <tr>
                <td class="table_td">
                    <?php echo "{$info['username']}";?>
                </td>
                <td class="table_td">
                    <?php echo "{$info['phone']}";?>
                </td>
                <td class="table_td">
                    <?php echo "{$info['email']}";?>
                </td>
                <td class="table_td">
                    <?php echo "{$info['password']}";?>
                </td>
            </tr>
            <?php
            };
            ?>
        </table>
    </div>
</body>
</html>