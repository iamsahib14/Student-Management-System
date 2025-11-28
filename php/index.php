<?php
error_reporting(0);
session_start();
session_destroy();

if($_SESSION['message'])
{
    $message = $_SESSION['message'];
    // echo "<script type='text/javascript'>
    // alert($message);
    // </script>";
//     echo "<div class='alert alert-primary' role='alert'>
//      ($message);
// </div>";
echo "<div class='alert alert-success' role='alert'>
  <h4 class='alert-heading'>Well done!</h4>
  ($message);
</div>";
}

$host = "localhost";
$user= "root";
$password = "";
$db = "schoolproject";

$conn = mysqli_connect($host , $user ,$password , $db); 

$sql="SELECT * FROM teacher";

$result=mysqli_query($conn , $sql);

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management System</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <nav>
        <label class="logo">Moordale Secondary</label>
        <ul>
            <li><a href="">Home</a></li>
            <li><a href="">Contact Us</a></li>
            <li><a href="">Admission</a></li>
            <li><a href="login.php" class="btn btn-success">Login</a></li>
            </li>
        </ul>
    </nav>
    
    <div class="section1">
        <label for=""class="img_text"> We Teach Student With Care </label>
        <img class="main_img" src="img/school.png">
    </div>
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <img class="welcome_img" src="img/playground.jpg">

            </div>
            <div class="col-md-8">
                <h1>Welcome to Moordale Secondary</h1>
                <p> Moordale Secondary Schoolol is a private educational institution that follows the Moordale International Education curriculum. It is known for offering a high-quality, international standard of education that prepares students for IGCSE and A-Level examinations.The school serves students from [Kindergarten/Grade 1] through [Grade 12/A-Level], providing a comprehensive academic program along with a wide range of extracurricular activities. The curriculum emphasizes critical thinking, creativity, and global awareness, with subjects including English, Mathematics, Science, Humanities, and Foreign Languages.Moordale Secondary School typically features modern facilities such as science laboratories, computer labs, libraries, and sports grounds. Teachers are trained in international teaching methodologies, and classes are conducted in English.</p>
                
            </div>
        </div>
    </div>
    <br>
    <center>
        <h1>Our Teachers </h1>
    </center>

    <div class="container">
        <div class="row">
            <?php
            while($info=$result->fetch_assoc())
            {
            ?>
            <div class="col-md-4">
                <img class="teacher" src="<?php echo "{$info['image']}";?>">
                <br>
                <h3><?php echo "{$info['name']}";?></h3>
                <p><?php echo "{$info['description']}";?></p>
                <!-- <p class="coach">At our school, we are proud to have a team of dedicated, qualified, and caring teachers who play a key role in shaping our students’ academic and personal growth.</p> -->

            </div>

            <?php 
            };
            ?>
            <!-- <div class="col-md-4">
                <img class="teacher" src="img/teacher2.png">
                <p class="coach">Our teachers are not only subject experts, but also passionate educators who understand the importance of creating a friendly and inclusive learning environment. They use a mix of modern teaching methods and traditional values to make lessons engaging, clear, and meaningful.</p>
                
            </div>
            <div class="col-md-4">
                <img class="teacher" src="img/teacher3.png">
                <p class="coach">In short, our teachers are the heart of our school – professional, approachable, and deeply dedicated to making a difference in students’ lives.</p>
                
            </div> -->

        </div>
    </div>
    <br>
     <center>
        <h1>Our Courses </h1>
    </center>
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <img class="teacher" src="img/web_development.png">
                <h3>Web Development</h3>
                <p class="coach">Web Development is the process of creating and maintaining websites. It involves building everything from simple static pages to complex web applications. Web development includes front-end development (what users see and interact with) and back-end development (the server, database, and logic behind the scenes). Common languages used include HTML, CSS, JavaScript, and frameworks like React or Node.js. Web developers ensure that websites are fast, user-friendly, and work well on all devices.</p>

            </div>
            <div class="col-md-4">
                <img class="teacher" src="img/graphic_design.png">
                 <h3>Graphic Design</h3>
                <p class="coach">Graphic Design is the art of creating visual content to communicate messages. Designers use images, colors, typography, and layout to make posters, logos, websites, advertisements, and more. It combines creativity and technology to make content attractive and easy to understand.</p>
                
            </div>
            <div class="col-md-4">
                <img class="teacher" src="img/digital_marketing.png">
                 <h3>Digital Marketing</h3>
                <p class="coach">Digital Marketing is the use of online platforms like websites, social media, search engines, and email to promote products or services. It helps businesses reach the right audience, increase visibility, and grow their brand using digital tools and strategies.</p>
                
            </div>

        </div>
    </div>
    <br>
    <center>
       <h1>Admission Form</h1>
    </center>
    <br>
    <div class="admission_form">
        <form action="data_check.php" method="POST">
            <div class="adm_in">
                <label class="label_text" for="">Name</label>
                <input class="input_deg" type="text" name="name">
            </div>
            <div class="adm_in">
                <label class="label_text" for="">Email</label>
                <input class="input_deg" type="email" name="email">
            </div>
            <div class="adm_in">
                <label class="label_text" for="">Phone No</label>
                <input class="input_deg" type="text" name="phone">
            </div>
            <div class="adm_in">
                <label class="label_text" for="">Message</label>
                <textarea name="" id="input_txt" name="message"></textarea>
            </div>
            <div class="adm_in">
                <input class="btn btn-primary"type="submit" id="btn_apply" value = "Apply" name="Apply">
            </div>
        </form>
    </div>  
    <br>
<footer>
    <h3>All Copyright reserved by Moordale Tech Solution. </h3>
</footer>
</body>
</html>