<?php
include "database.php";
session_start();

include "login_database.php";

$message = "";

if (isset($_POST['reserve'])) {



  if (!isset($_SESSION['User_ID'])) {  
    $message = "الرجاء تسجيل الدخول أولا";
  } else {
    $customer_id = (int)$_SESSION['User_ID'];   
    $service_id  = (int)$_POST['service_id'];

    $stmt = $conn->prepare("INSERT INTO reservation (Customer_Id, Service_Id, Res_Date) VALUES (?, ?, NOW())");
    $stmt->bind_param("ii", $customer_id, $service_id);

    if ($stmt->execute()) {
      $message = "تم حجز الخدمة بنجاح";
    } else {
      $message = "حدث خطأ أثناء الحجز: " . $stmt->error;
    }
    $stmt->close();
  }
}

$services = [];
$res = mysqli_query($conn, "SELECT * FROM service");
while ($row = mysqli_fetch_assoc($res)) {
  $services[] = $row;
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>FAB SALON</title>

  <link rel="stylesheet" href="css/bootstrap.css">
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/login.css">
  <link rel="stylesheet" href="css/Service_b.css">
</head>
<body>

<?php include "header.php"; ?>

<section class="shop_section layout_padding">
  <div class="container">
    <h2 class="text-center">أحدث المنتجات</h2>

    <div class="row">
      <?php foreach ($services as $service): ?>
      <div class="col-sm-6 col-md-4 col-lg-3">
        <div class="box">

          <div class="img-box">
            <img src="data:image/jpeg;base64,<?= base64_encode($service['Service_Image']) ?>">
          </div>

          <div class="detail-box">
            <h6><?= $service['Service_Name'] ?></h6>
            <h6>السعر <span><?= $service['Service_Price'] ?> ر.س</span></h6>
          </div>

          <form method="post">
            <input type="hidden" name="service_id" value="<?= $service['Service_Id'] ?>">
            <button type="submit" name="reserve">أحجز الأن</button>
          </form>

        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<footer class="footer_section">
  <p>FAB SALON</p>
</footer>

<script src="js/bootstrap.js"></script>
<script src="js/custom.js"></script>

<?php if ($message !== ""): ?>
<script>
  alert("<?= $message ?>");
</script>
<?php endif; ?>

</body>
</html>
