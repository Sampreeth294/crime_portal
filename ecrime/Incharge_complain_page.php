<!DOCTYPE html>
<html>
<head>

<?php
session_start();
include("connecteddatabase.php"); // modern DB connection

if (!isset($_SESSION['x'])) {
    header("location:inchargelogin.php");
    exit();
}

$i_id = $_SESSION['email'];

// Get incharge location
$result1 = mysqli_query($connection, "SELECT location FROM police_station WHERE i_id='$i_id'");
if (!$result1) {
    die("Query failed: " . mysqli_error($connection));
}

$q2       = mysqli_fetch_assoc($result1);
$location = $q2['location'];

// Search complaint
if (isset($_POST['s2']) && $_SERVER["REQUEST_METHOD"] == "POST") {

    $cid = $_POST['cid'];
    $_SESSION['cid'] = $cid;

    $qu = mysqli_query($connection, "SELECT inc_status, location FROM complaint WHERE c_id='$cid'");
    if (!$qu) {
        die("Query failed: " . mysqli_error($connection));
    }

    $q = mysqli_fetch_assoc($qu);

    if (!$q) {
        echo "<script>alert('Complaint ID not found');</script>";
    } else {
        $inc_st = $q['inc_status'];
        $loc    = $q['location'];

        if ($loc != $location) {
            echo "<script>alert('Case Not of your Location');</script>";
        } elseif ($inc_st == "Unassigned") {
            header("location:Incharge_complain_details.php");
            exit();
        } else {
            header("location:incharge_complain_details1.php");
            exit();
        }
    }
}

// Load all complaints of location
$query  = "SELECT c_id, type_crime, d_o_c, location, inc_status, p_id 
           FROM complaint 
           WHERE location='$location' 
           ORDER BY c_id DESC";

$result = mysqli_query($connection, $query);

if (!$result) {
    die("Query failed: " . mysqli_error($connection));
}
?>

<title>Incharge Homepage</title>

<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/css/bootstrap.min.css">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css">
<link href="https://fonts.googleapis.com/css?family=Lato:300,400,700" rel="stylesheet">

<script>
function f1() {
    var sta2 = document.getElementById("ciid").value;
    var x2 = sta2.indexOf(' ');
    if (sta2 !== "" && x2 >= 0) {
        document.getElementById("ciid").value = "";
        alert("Space Not Allowed");
    }
}
</script>

</head>
<body style="background-color: #dfdfdf">

<nav class="navbar navbar-default navbar-fixed-top">
  <div class="container">

    <div class="navbar-header">
      <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar">
        <span class="sr-only">Toggle navigation</span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
      </button>
      <a class="navbar-brand" href="home.php"><b>Crime Portal</b></a>
    </div>

    <div id="navbar" class="collapse navbar-collapse">
      <ul class="nav navbar-nav">
        <li><a href="official_login.php">Official Login</a></li>
        <li><a href="inchargelogin.php">Incharge Login</a></li>
        <li class="active"><a href="Incharge_complain_page.php">Incharge Home</a></li>
      </ul>

      <ul class="nav navbar-nav navbar-right">
        <li class="active"><a href="Incharge_complain_page.php">View Complaints</a></li>
        <li><a href="incharge_view_police.php">Police Officers</a></li>
        <li><a href="inc_logout.php">Logout &nbsp <i class="fa fa-sign-out"></i></a></li>
      </ul>
    </div>

  </div>
</nav>

<form style="margin-top: 7%; margin-left: 40%;" method="post">
  <input type="text" name="cid"
         style="width: 250px; height: 30px; background-color:white;"
         placeholder="&nbsp Complaint Id"
         id="ciid" onfocusout="f1()" required>
  <div>
    <input class="btn btn-primary" type="submit" value="Search" name="s2"
           style="margin-top: 10px; margin-left: 11%;">
  </div>
</form>

<div style="padding:50px;">
  <table class="table table-bordered">

    <thead style="background-color:black; color:white;">
      <tr>
        <th>Complaint Id</th>
        <th>Type of Crime</th>
        <th>Date of Crime</th>
        <th>Location</th>
        <th>Complaint Status</th>
        <th>Police ID</th>
      </tr>
    </thead>

    <tbody style="background-color:white; color:black;">
    <?php while ($rows = mysqli_fetch_assoc($result)) { ?>
      <tr>
        <td><?php echo $rows['c_id']; ?></td>
        <td><?php echo $rows['type_crime']; ?></td>
        <td><?php echo $rows['d_o_c']; ?></td>
        <td><?php echo $rows['location']; ?></td>
        <td><?php echo $rows['inc_status']; ?></td>
        <td><?php echo $rows['p_id']; ?></td>
      </tr>
    <?php } ?>
    </tbody>

  </table>
</div>

<div style="position: fixed;
   left: 0;
   bottom: 0;
   width: 100%;
   height: 30px;
   background-color: rgba(0,0,0,0.8);
   color: white;
   text-align: center;">
  <h4 style="color:white;">&copy <b>2026 Crime Portal | All Right Reserved</b></h4>
</div>

<script src="https://code.jquery.com/jquery-2.1.4.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/js/bootstrap.min.js"></script>

</body>
</html>
