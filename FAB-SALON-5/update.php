<?php
include "database.php";
session_start();

$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM service WHERE Service_Id = $id");
$data = mysqli_fetch_assoc($result);

if(isset($_POST['UpdateSer'])){

  $name  = mysqli_real_escape_string($conn,$_POST['Service_Name']);
  $price = mysqli_real_escape_string($conn,$_POST['Service_Price']);

  if(!empty($_FILES['uploadimage']['name'])){
    $img = file_get_contents($_FILES['uploadimage']['tmp_name']);
    $img = mysqli_real_escape_string($conn,$img);

    $sql = "UPDATE service SET 
            Service_Name='$name',
            Service_Price='$price',
            Service_Image='$img'
            WHERE Service_Id=$id";
  } else {
    $sql = "UPDATE service SET 
            Service_Name='$name',
            Service_Price='$price'
            WHERE Service_Id=$id";
  }

  mysqli_query($conn,$sql);
  header("Location: manage.php");
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>FAB SALON - Update Service</title>
  <link rel="stylesheet" href="css/bootstrap.css">
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/Service_b.css">
  <link rel="stylesheet" href="css/login.css">
</head>

<body>

<?php include("header.php"); ?>

<section class="shop_section layout_padding">
<div class="container">

<div class="heading_container heading_center">
<h2>تعديل الخدمة</h2>
</div>

<div class="landing">
<div class="tbox">

<form method="post" enctype="multipart/form-data">

<table>
<tr>
<th colspan="2">بيانات الخدمة</th>
</tr>

<tr>
<td>اسم الخدمة</td>
<td>
<input type="text" name="Service_Name" value="<?php echo $data['Service_Name']; ?>" required>
</td>
</tr>

<tr>
<td>سعر الخدمة</td>
<td>
<input type="text" name="Service_Price" value="<?php echo $data['Service_Price']; ?>" required>
</td>
</tr>

<tr>
<td>الصورة الحالية</td>
<td>
<img style="width:120px;border-radius:10px;"
src="data:image/jpeg;base64,<?php echo base64_encode($data['Service_Image']); ?>">
</td>
</tr>

<tr>
<td>تغيير الصورة</td>
<td>
<input type="file" name="uploadimage">
</td>
</tr>

<tr>
<td colspan="2" style="text-align:center;">
<button type="submit" name="UpdateSer" class="btnr">تحديث الخدمة</button>
<a href="manage.php" class="btnr">رجوع</a>
</td>
</tr>

</table>

</form>

</div>
</div>
</div>
</section>

<footer class="container-fluid footer_section">
<p>FAB SALON</p>
</footer>

</body>
</html>
