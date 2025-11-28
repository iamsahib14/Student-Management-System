<?php
session_start();
error_reporting(0); 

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

$sql="SELECT * FROM teacher";

$result=mysqli_query($conn,$sql);


if($_GET['teacher_id']){
    $t_id=$_GET['teacher_id'];
    $sql2="DELETE FROM teacher where id='$t_id'";
    $result2=mysqli_query($conn,$sql2);

    if($result2){
        echo"<div class='alert alert-danger d-flex align-items-center' role='alert'>
           <svg class='bi flex-shrink-0 me-2' width='24' height='24' role='img' aria-label='Danger:'><use xlink:href='#exclamation-triangle-fill'/></svg>
           <div>
            Deleted successfully
            </div>
            </div>";
            header('location:admin_view_teacher.php');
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
        .table_th{
    padding: 20px;
    font-size: 20px;   
}
.table_td{
    padding: 20px;
    font-size: 20px;   
    background-color: skyblue;
}
.img{
    height: 100px;
    width: 100px;
}
table
{
    border: 1px solid #353131ff !important;
}
table td
{
    padding: 20px;
    border: 1px solid #353131ff !important;
    background-color: #1cddf2ff;
}
table th
{
    border: 1px solid #353131ff !important;
}
    </style>
<body>
    <?php
  include 'admin_sidebar.php';
  
  ?>
   

    <div class="content">
        <center>
        <h1>View All Teacher Data</h1>
        <table >
            <tr> 
                <th class="table_th">Teacher Name</th>
                <th class="table_th">About Teacher</th>
                <th class="table_th">Image</th>
                <th class="table_th">Delete</th>
            </tr>
            <?php
            while($info=$result->fetch_assoc())
            {
            ?>
            <tr>
                <td>
                    <?php echo"{$info['name']}";?>
                </td>
                <td>
                    <?php echo"{$info['description']}";?>
                </td>
                <td>
                   <img class="img" src="<?php echo"{$info['image']}";?>" alt="#"> 
                </td>
                <td>
                    <?php
                    echo "<a href='admin_view_teacher.php?teacher_id={$info['id']}'  class='btn btn-danger'>
                    Delete
                    </a>";
                    ?></td>

            </tr>
            <?php
            }; 
            ?>
        </table>
        </center>
    </div>
</body>
</html>