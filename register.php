<?php
$con = mysqli_connect('localhost', 'root', '', '2508b_ecom');
if(isset($_POST['reguser'])){
$username = $_POST['name'];
$useremail = $_POST['email'];
$password = $_POST['password'];
$number = $_POST['number'];
$insert = mysqli_query($con, "INSERT INTO `users`(`name`, `email`, `password`, `number`) VALUES ('$username', '$useremail', '$password', '$number')");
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
<input type="text" name="name" id="" placeholder="Enter Your Name">
<br>
<br>
<input type="email" name="email" id="" placeholder="Enter Your Email">
<br>
<br>
<input type="password" name="password" id="" placeholder="Enter Your password">
<br>
<br>
<input type="number" name="number" id="" placeholder="Enter Your Number">
<br>
<br>
<button type="submit" name="reguser">Register Here</button>
    </form>
</body>
</html>