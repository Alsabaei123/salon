<?php
	include "database.php";
  include("login_database.php");
	session_start();
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <title>FAB SALON</title>
  <link rel="stylesheet" type="text/css" href="css/bootstrap.css" />
  <link href="css/style.css" rel="stylesheet" />
  <link href="css/index.css" rel="stylesheet" />
</head>
<body>
  
    <?php include("header.php");?>
    
    <div class="landing">
      <div class="intro-text">
        <h1>صالون FAB يرحب بك</h1>
        <p>يهدف موقع صالون فاب على تسهيل عملية تقديم الخدمات لزبائننا الكرام </p>
      </div>
    </div>
    <div class="features">
      <div class="container">
        <div class="feat">
          <i class="fas fa-magic fa-3x"></i>
          <h3>أخبرنا بفكرتك</h3>
          <p>تعتبر المشاغل النسائية من اهم الاماكن المخصص للاستجمام والراحة في العالم وخاصتا في مجتمعاتنا في مواسم الاعراس والاعياد ولاكن بعض المشاغل النسائية تفتقر لترتيب وتنظيم الحجوزات مما يؤدي الا التزاحم وتكدس الزبائن في الداخل ، لذألك تهدف فكرة مشروعنا على تسهيل خدمات الحجوزات في أحدا المشاغل النسائية (مشغل فاب)  مما يؤدي حجز الخدمة مسبقا من الموقع الالكتروني والقدوم في الموعد مما يؤدي الى تسهيل تقديم الخدمات لزائرات .</p>
        </div>
        <div class="feat">
          <i class="far fa-gem fa-3x"></i>
          <h3>ماهي الخدمات التي نقدمها</h3>
          <p>يتوفر في مشغلنا العديد من الخدمات تزيد من جمالك وجاذبيتك انستي ومنها :خدمات الشعر قص وصبغ وتسريحة وجميع المعالجات الخاصه بعناية الشعر ،خدمات الاسبا ومنها الحمام المغربي والدلكة السودانية والمساج بجميع انواعه والبداكير والمناكير وخدمة المكياج والعناية بالبشرة
          </p>
        </div>
        <div class="feat">
          <i class="fas fa-globe-asia fa-3x"></i>
          <h3>موقع فرعنا</h3>
          <p>  جازان</p>
        </div>
      </div>
    </div>

  <footer class="container-fluid footer_section">
  <p>
    FAB SALON
  </p>
</footer>
 
  <script src="js/bootstrap.js"></script>
  <script src="js/custom.js"></script>

</body>
</html>