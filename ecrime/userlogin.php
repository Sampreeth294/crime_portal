<!DOCTYPE html>
<html>
<head>
<?php
session_start();
include("connecteddatabase.php"); // mysqli connection

if (isset($_POST['s']) && $_SERVER["REQUEST_METHOD"] == "POST") {

    $_SESSION['x'] = 1;

    $name = $_POST['email'];
    $pass = $_POST['password'];

    $query = "SELECT u_id, u_pass FROM user WHERE u_id='$name' AND u_pass='$pass'";
    $result = mysqli_query($connection, $query);

    $_SESSION['u_id'] = $name;

    if (mysqli_num_rows($result) == 0) {
        echo "<script>alert('Id or Password not Matched.');</script>";
    } else {
        header("location:complainer_page.php");
        exit();
    }
}
?>
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/css/bootstrap.min.css">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css">
<link href="http://fonts.googleapis.com/css?family=Lato:300,400,700,300italic,400italic,700italic" rel="stylesheet">

<script>
function f1() {
    var e = document.getElementById("exampleInputEmail1").value;
    var p = document.getElementById("exampleInputPassword1").value;
    if (e.indexOf(' ') >= 0) {
        alert("Space Not Allowed");
        document.getElementById("exampleInputEmail1").value = "";
    }
    if (p.indexOf(' ') >= 0) {
        alert("Space Not Allowed");
        document.getElementById("exampleInputPassword1").value = "";
    }
}
</script>

<title>Complainant Login</title>
</head>

<body style="background-image:url(regi_bg.jpeg); background-size:cover;">
<nav class="navbar navbar-default navbar-fixed-top">
  <div class="container">
    <div class="navbar-header">
      <a class="navbar-brand" href="home.php"><b>Crime Portal</b></a>
    </div>
  </div>
</nav>

<div align="center">
  <div class="form" style="margin-top:15%">
    <form method="post">
      <div class="form-group" style="width:30%">
        <label><h3 style="color:white">User Id</h3></label>
        <input type="email" class="form-control" id="exampleInputEmail1" name="email" required onfocusout="f1()">
      </div>

      <div class="form-group" style="width:30%">
        <label><h3 style="color:white">Password</h3></label>
        <input type="password" class="form-control" id="exampleInputPassword1" name="password" required onfocusout="f1()">
      </div>

      <button type="submit" class="btn btn-primary" name="s">Submit</button>
    </form>
  </div>
</div>
</body>
</html>
