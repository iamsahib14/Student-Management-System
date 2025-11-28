<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login.php</title>
    <link rel="stylesheet" href="style1.css">
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body background="img/playground.jpg" class="body_deg">
    <center>
        <div class="form_deg">
            <center class="title_deg">
                Login Foam
                <h4>
                <?php
                session_start();
                error_reporting(0);
                echo $_SESSION["loginMessage"];
                
                ?>
                </h4>
            </center>

            <form action="login_check.php" method="POST" class="login_foam">
                
                <div>
                    <label for="" class="label_deg">Username</label>
                    <input type="text" name="username">
                </div>
                <div>
                    <label for="" class="label_deg">Password</label>
                    <input type="text" name="password">
                </div>
                <div>
                    <input type="submit" name="submit" value="Login" class="btn btn-primary">
                    <!-- <button type="button" name="Success" class="btn btn-success">Success</button> -->
                </div>
            </form>
        </div>
    </center>
    
</body>
</html>