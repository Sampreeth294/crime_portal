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

/* Location filter */
if (!isset($_SESSION['loc'])) {
    header("location:headHome.php");
    exit();
}

$loc = $_SESSION['loc'];

/* Load complaints by location */
$query = "SELECT c_id, type_crime, d_o_c, location
          FROM complaint
          WHERE location = '$loc'
          ORDER BY c_id DESC";

$result = mysqli_query($connection, $query);

if (!$result) {
    die("Query failed: " . mysqli_error($connection));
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
  <form style="margin-top: 5%; margin-left: 40%;" method="post">
    <input type="text" name="cid" style="width: 250px; height: 30px;"
           placeholder="Complaint Id" id="ciid" onfocusout="f1()" required>
    <div>
      <input class="btn btn-primary" type="submit" value="Search" name="s1"
             style="margin-top: 10px; margin-left: 11%;">
    </div>
  </form>
</div>

<div style="padding:50px;">
  <h4 style="color:white;"><b>Showing complaints for location:</b> <?php echo htmlspecialchars($loc); ?></h4>

  <table class="table table-bordered">
    <thead class="thead-dark" style="background-color: black; color:white;">
      <tr>
        <th>Complaint Id</th>
        <th>Type of Crime</th>
        <th>Date of Crime</th>
        <th>Location of Crime</th>
      </tr>
    </thead>

    <tbody style="background-color: white; color: black;">
    <?php while ($rows = mysqli_fetch_assoc($result)) { ?>
      <tr>
        <td><?php echo $rows['c_id']; ?></td>
        <td><?php echo htmlspecialchars($rows['type_crime']); ?></td>
        <td><?php echo htmlspecialchars($rows['d_o_c']); ?></td>
        <td><?php echo htmlspecialchars($rows['location']); ?></td>
      </tr>
    <?php } ?>
    </tbody>

  </table>
</div>

<script src="https://code.jquery.com/jquery-2.1.4.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/js/bootstrap.min.js"></script>

</body>
</html>
