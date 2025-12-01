<?php include 'db_connect.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Barangay Management System</title>

<style>
/* SAME CSS YOU PROVIDED — paste your full CSS exactly here */
</style>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
</head>
<body>

<div class="container">

  <!-- Sidebar -->
  <div class="sidebar">
    <div class="logo-section">
      <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/e/e5/Seal_of_the_Philippines.svg/1024px-Seal_of_the_Philippines.svg.png">
      <h2>Barangay Bayan</h2>
      <p>Barangay Management System</p>
    </div>

    <div class="menu">
      <button onclick="loadPage('dashboard.php')" class="active"><span class="icon"><i class="fa fa-house"></i></span> Dashboard</button>
      <button onclick="loadPage('new_resident.php')"><span class="icon"><i class="fa fa-user-plus"></i></span> New Resident</button>
      <button onclick="loadPage('resident_records.php')"><span class="icon"><i class="fa fa-address-book"></i></span> Resident Records</button>
      <button onclick="loadPage('blotter.php')"><span class="icon"><i class="fa fa-calendar-check"></i></span> Blotter Records</button>
      <button onclick="loadPage('residents_list.php')"><span class="icon"><i class="fa fa-users"></i></span> Residents List</button>
      <button onclick="loadPage('reports.php')"><span class="icon"><i class="fa fa-file-alt"></i></span> Reports</button>
      <button onclick="loadPage('settings.php')"><span class="icon"><i class="fa fa-cog"></i></span> Settings</button>

      <button onclick="logoutUser()"><span class="icon"><i class="fa fa-right-from-bracket"></i></span> LogOut</button>
    </div>

    <div class="greeting">
      <div>Good Day</div>
      <div id="dateTime" class="time"></div>
    </div>
  </div>

  <!-- MAIN CONTENT AREA -->
  <main class="main-content" id="contentArea">
      <?php include 'dashboard.php'; ?>
  </main>

</div>

<script>
// LOAD PHP PAGES WITHOUT REFRESHING
function loadPage(page) {
    const xhttp = new XMLHttpRequest();
    xhttp.onload = function() {
        document.getElementById("contentArea").innerHTML = this.responseText;

        // highlight active
        document.querySelector(".menu button.active")?.classList.remove("active");
        event.target.classList.add("active");
    }
    xhttp.open("GET", page, true);
    xhttp.send();
}

// LOGOUT
function logoutUser() {
    if (confirm("Are you sure you want to logout?")) {
        window.location.href = "login.php";
    }
}

// DATE & TIME
function updateDateTime() {
    const now = new Date();
    const date = now.toLocaleDateString("en-US", { weekday:"long", month:"long", day:"numeric", year:"numeric" });
    const time = now.toLocaleTimeString("en-US", { hour12:true });
    document.getElementById("dateTime").innerHTML = date + "<br>" + time;
}
setInterval(updateDateTime, 1000);
updateDateTime();
</script>

</body>
</html>
