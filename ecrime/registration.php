<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/css/bootstrap.min.css">

    <!-- YOUR EXISTING CSS -->
    <link href="complainer_page.css" rel="stylesheet">

    <!-- ONLY LABEL VISIBILITY FIX -->
    <style>
        /* ===== ONLY BLUE LABELS VISIBLE ===== */
        .login-form p {
            color: #fff !important;   /* blue text */
            font-weight: bold;
            font-size: 15px;
            margin-bottom: 5px;
            background: none;
        }

        /* ===== KEEP INPUTS SAME AS BEFORE ===== */
        .login-form input,
        .login-form select {
            background: rgba(255,255,255,0.15);
            color: #fff;
            border: none;
        }
    </style>

<?php
include("connecteddatabase.php");

if (isset($_POST['s']) && $_SERVER["REQUEST_METHOD"] == "POST") {

    $u_name = trim($_POST['name']);
    $u_id   = trim($_POST['email']);
    $u_pass = $_POST['password'];
    $u_addr = trim($_POST['adress']);
    $a_no   = trim($_POST['aadhar_number']);
    $gen    = $_POST['gender'];
    $mob    = trim($_POST['mobile_number']);

    if (
        strpos($u_id, ' ') !== false ||
        strpos($u_pass, ' ') !== false ||
        strpos($a_no, ' ') !== false ||
        strpos($mob, ' ') !== false
    ) {
        echo "<script>alert('Spaces are not allowed in Email, Password, Aadhar, or Mobile');</script>";
    } else {

        $reg = "INSERT INTO user (u_name, u_id, u_pass, u_addr, a_no, gen, mob)
                VALUES ('$u_name','$u_id','$u_pass','$u_addr','$a_no','$gen','$mob')";

        $res = mysqli_query($connection, $reg);

        if (!$res) {
            echo "<script>alert('User Already Exists');</script>";
        } else {
            echo "<script>alert('User Registered Successfully');</script>";
            echo "<script>window.location.href='userlogin.php';</script>";
            exit();
        }
    }
}
?>

<script>
function f1() {

    if (name1.value.trim() === "") { alert("Name cannot be empty"); return false; }
    if (email1.value.includes(" ")) { alert("Space not allowed in Email"); return false; }
    if (pass.value.includes(" ")) { alert("Space not allowed in Password"); return false; }
    if (addr.value.trim() === "") { alert("Address cannot be empty"); return false; }
    if (aadh.value.includes(" ")) { alert("Space not allowed in Aadhar"); return false; }
    if (mobno.value.includes(" ")) { alert("Space not allowed in Mobile"); return false; }

    return true;
}
</script>

</head>

<body>

<nav class="navbar navbar-default navbar-fixed-top">
  <div class="container">
    <div class="navbar-header">
      <a class="navbar-brand" href="home.php"><b>Crime Portal</b></a>
    </div>
    <ul class="nav navbar-nav">
      <li class="active"><a href="registration.php">Registration</a></li>
    </ul>
  </div>
</nav>

<div class="video" style="margin-top: 5%"> 
  <div class="center-container">
    <div class="bg-agile">
      <br><br>
      <div class="login-form">	

        <form method="post" onsubmit="return f1();">

          <p>Full Name</p>
          <input type="text" name="name" id="name1" required>

          <p>Email-Id</p>
          <input type="email" name="email" id="email1" required>

          <p>Password</p>
          <input type="password" name="password" id="pass" required>

          <p>Home Address</p>
          <input type="text" name="adress" id="addr" required>

          <p>Aadhar Number</p>
          <input type="text" name="aadhar_number"
                 minlength="12" maxlength="12"
                 pattern="[0-9]{12}"
                 id="aadh" required>

          <p>Gender</p>
          <select class="form-control" name="gender">
            <option>Male</option>
            <option>Female</option>
            <option>Others</option>
          </select>

          <p>Mobile</p>
          <input type="text" name="mobile_number"
                 minlength="10" maxlength="10"
                 pattern="[0-9]{10}"
                 id="mobno" required>

          <br><br>
          <input type="submit" value="Submit" name="s">

        </form>	

      </div>	
    </div>
  </div>	
</div>	

</body>
</html>
