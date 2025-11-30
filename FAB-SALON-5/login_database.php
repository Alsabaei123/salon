<?php


    function loginForRegister($conn){
      $sql = "SELECT * FROM `customer` ORDER BY Customer_Id DESC LIMIT 1";
      $res = $conn->query($sql);
      if ($res->num_rows > 0) {
      $ro = $res->fetch_assoc();
      $_SESSION["User_ID"] = $ro["Customer_Id"];
      echo "<script>window.open('index.php','_self');</script>";
  }
    }

if (isset($_POST["login"])) {

  $sql = "select * from Customer where Customer_Username='{$_POST["username"]}' and Customer_Password='{$_POST["pswd"]}'";
  $res = $conn->query($sql);
  if ($res->num_rows > 0) {
    $ro = $res->fetch_assoc();
    $_SESSION["User_ID"] = $ro["Customer_Id"];
    echo "<script>window.open('index.php','_self');</script>";
  }
  
  else {

    $sql = "select * from Admin where Admin_Username='{$_POST["username"]}' and Admin_Password='{$_POST["pswd"]}'";
    $res = $conn->query($sql);
    if ($res->num_rows > 0) {
      $ro = $res->fetch_assoc();
      $_SESSION["Admin_ID"] = $ro["Admin_Id"];
      echo "<script>window.open('index.php','_self');</script>";
    } else {
      echo "<script>alert('No user with this info')</script>";
    }
  }
}

if (isset($_POST["Sign"])) {
  $s = "INSERT INTO `customer` VALUES (NULL, '{$_POST["username"]}', '{$_POST["name"]}', '{$_POST["email"]}', '{$_POST["pswd"]}')";
  if ($conn->query($s)) {
    echo "<script>alert('you have registered successfully')</script>";
    loginForRegister($conn);
    echo "<script>window.open('index.php','_self');</script>";
  } else {
    echo "<script>alert('an error has ouured in registering')</script>";
  }
}

function checkSession()
{
  if (isset($_SESSION['User_ID']))
    echo 'true';
  else
    echo 'false';
}
