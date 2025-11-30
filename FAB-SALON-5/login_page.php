<?php 

include "database.php";
session_start();
include("login_database.php");

?>

<!DOCTYPE html>
<html>

<head>
	<title>login page</title>
	<link rel="stylesheet" type="text/css" href="css/login_page.css">
</head>

<body>
<div class="main">
        <input type="checkbox" id="chk" aria-hidden="true">
        <div class="signup">
          <button class="closebtn" onclick="openHome()">الصفحة الرئيسية</button>
          <form method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>">
            <label for="chk" aria-hidden="true">Sign up</label>
            <input type="text" name="username" placeholder="username" required="">
            <input type="text" name="name" placeholder="name" required="">
            <input type="email" name="email" placeholder="Email" required="">
            <input type="password" name="pswd" placeholder="Password" required="">
            <button type="submit" name="Sign">Sign up</button>
          </form>
        </div>

        <div class="login">
          <form method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>">
            <label for="chk" aria-hidden="true">Login</label>
            <input type="text" name="username" placeholder="username" required="">
            <input type="password" name="pswd" placeholder="Password" required="">
            <button type="submit" name="login">Login</button>
          </form>
        </div>
      </div>
    </div>
  </div>
  

  <script>

function openHome() {
	window.open('index.php','_self');
    }
  </script>
</body>

</html>