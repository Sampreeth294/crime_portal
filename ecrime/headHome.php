<!DOCTYPE html>
<html>
<head>

<?php
session_start();
include("connecteddatabase.php");

if (!isset($_SESSION['x'])) {
    header("location:headlogin.php");
    exit();
}

/* Search by Complaint ID */
if (isset($_POST['s1']) && $_SERVER["REQUEST_METHOD"] == "POST") {
    $cid = trim($_POST['cid']);

    if ($cid !== "") {
        $_SESSION['cid'] = $cid;
        header("location:head_case_details.php");
        exit();
    }
}

/* Search by Location */
if (isset($_POST['s2']) && $_SERVER["REQUEST_METHOD"] == "POST") {
    $loc = trim($_POST['loc']);

    if ($loc !== "") {
        $_SESSION['loc'] = $loc;
        header("location:headHome1.php");
        exit();
    }
}
?>

<title>HQ Homepage</title>

<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/css/bootstrap.min.css">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css">
<link href="http://fonts.googleapis.com/css?family=Lato:300,400,700" rel="stylesheet">

<script>
function f1() {
    var sta2 = document.getElementById("ciid").value;
    var x2   = sta2.indexOf(' ');

    if (sta2 !== "" && x2 >= 0) {
        document.getElementById("ciid").value = "";
        alert("Spaces are not allowed");
    }
}
</script>

</head>

<body style="background-image: url(search1.jpeg); background-size: cover;">

<nav class="navbar navbar-default navbar-fixed-top">
  <div class="container">

    <div class="navbar-header">
      <a class="navbar-brand" href="home.php"><b>Crime Portal</b></a>
    </div>

    <div id="navbar" class="collapse navbar-collapse">

      <ul class="nav navbar-nav">
        <li><a href="official_login.php">Official Login</a></li>
        <li><a href="headlogin.php">HQ Login</a></li>
        <li class="active"><a href="headHome.php">HQ Home</a></li>
      </ul>

      <ul class="nav navbar-nav navbar-right">
        <li class="active"><a href="headHome.php">View Complaints</a></li>
        <li><a href="head_view_police_station.php">Police Stations</a></li>
        <li><a href="h_logout.php">Logout <i class="fa fa-sign-out"></i></a></li>
      </ul>

    </div>
  </div>
</nav>

<div>

  <!-- Search by Complaint ID -->
  <form style="margin-top: 10%; margin-left: 40%;" method="post">
    <input type="text" name="cid" style="width: 250px; height: 30px;"
           placeholder="Complaint Id" id="ciid" onfocusout="f1()" required>
    <div>
      <input class="btn btn-primary" type="submit" value="Search" name="s1"
             style="margin-top: 10px; margin-left: 11%;">
    </div>
  </form>

  <!-- Search by Location -->
  <form style="margin-top: 3%; margin-left: 40%;" method="post">
    <select name="loc" class="form-control" style="width: 250px;" required>
      <option value="">-- Select Location --</option>
      <?php
      $locResult = mysqli_query($connection, "SELECT DISTINCT location FROM police_station ORDER BY location ASC");

      if ($locResult) {
          while ($row = mysqli_fetch_assoc($locResult)) {
              echo "<option>" . htmlspecialchars($row['location']) . "</option>";
          }
      }
      ?>
    </select>

    <input class="btn btn-primary" type="submit" value="Search" name="s2"
           style="margin-top: 10px; margin-left: 11%;">
  </form>

</div>

<div style="position: fixed;
   left: 0;
   bottom: 0;
   width: 100%;
   background-color: rgba(0,0,0,0.6);
   color: white;
   text-align: center;">
  <h4 style="color: white;">&copy; <b>Crime Portal 2026</b></h4>
</div>

<script src="https://code.jquery.com/jquery-2.1.4.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/js/bootstrap.min.js"></script>

</body>
</html>
