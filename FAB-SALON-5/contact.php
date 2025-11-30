<?php
include "database.php";

$alert = "";

if (isset($_POST['send'])) {
    $name    = mysqli_real_escape_string($conn, $_POST['name']);
    $phone   = mysqli_real_escape_string($conn, $_POST['phone']);
    $email   = mysqli_real_escape_string($conn, $_POST['email']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    $sql = "INSERT INTO contact 
            (Contact_Name, Contact_Phone, Contact_Email, Contact_Address, Contact_Message) 
            VALUES ('$name', '$phone', '$email', '$address', '$message')";

    if (mysqli_query($conn, $sql)) {
        $alert = "<script>alert('تم إرسال رسالتك بنجاح، شكراً لك!'); document.querySelector('form').reset();</script>";
    } else {
        $alert = "<script>alert('حدث خطأ، لم يتم إرسال الرسالة!');</script>";
    }
    mysqli_close($conn);
}
?>

<!DOCTYPE html>
<html >
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>FAB SALON</title>
  <link rel="stylesheet" href="css/bootstrap.css">
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/contact.css">
</head>
<body>

<?php include "header.php"; ?>

<section class="contact_section layout_padding">
  <div class="container">
    <div class="heading_container">
      <h2>. . . للاستفسار يرجى الاتصال</h2>
    </div>
    <div class="row">
      <div class="col-md-8 mx-auto">
        <div class="form_container">
          <form method="POST">
            <div class="form-row">
              <div class="form-group col-md-6">
                <input type="text" class="form-control" name="name" placeholder="الاسم" required>
              </div>
              <div class="form-group col-md-6">
                <input type="text" class="form-control" name="phone" placeholder="رقم الجوال" required>
              </div>
            </div>
            <div class="form-row">
              <div class="form-group col-md-6">
                <input type="email" class="form-control" name="email" placeholder="الايميل" required>
              </div>
              <div class="form-group col-md-6">
                <input type="text" class="form-control" name="address" placeholder="العنوان" required>
              </div>
            </div>
            <div class="form-group">
              <textarea class="form-control" name="message" placeholder="الرسالة" rows="4" required></textarea>
            </div>
            <div class="d-flex justify-content-center">
              <button type="submit" name="send" class="btn btn-primary">إرسال</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<footer class="container-fluid footer_section">
  <p>FAB SALON</p>
</footer>

<?php echo $alert; ?>

<script src="js/jquery-3.4.1.min.js"></script>
<script src="js/bootstrap.js"></script>
<script src="js/custom.js"></script>
</body>
</html>