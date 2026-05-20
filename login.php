<?php
$con = mysqli_connect('localhost', 'root', '', '2508b_ecom');
if(isset($_POST['login'])){
$useremail = $_POST['email'];
$password = $_POST['password'];
$loginquery = mysqli_query($con, "SELECT * FROM `users` WHERE `email` = '$useremail' and `password` = '$password'");
$login = mysqli_fetch_assoc($loginquery);
$userrole = $login['role'];
if($login){
if($userrole == 'Admin'){
header('Location:admin/html/dashboard.php');
}
else{
header('Location:user/index.php');
}
}
else{
echo("Check your email and password");
header('Location:register.php');
}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="post">
<input type="email" name="email" id="" placeholder="Enter Your Email">
<br>
<br>
<input type="password" name="password" id="" placeholder="Enter Your password">
<br>
<br>
<button type="submit" name="login">Log In</button>
    </form>
</body>
</html>