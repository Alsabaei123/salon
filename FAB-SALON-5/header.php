<?php 
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>

<div class="hero_area">
  <header class="header_section">
    <div class="container-fluid">
      <nav class="navbar navbar-expand-lg custom_nav-container">
        <a class="navbar-brand" href="index.php">
          <span>
            <img src="images/log.jpg" alt="logo" style="height:50px;">
          </span>
          <span>FAB SALON</span>
        </a>

        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent"
                aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse  justify-content-center align-items-center " id="navbarSupportedContent">
          <ul class="navbar-nav ">

            <li class="nav-item">
              <a class="nav-link" href="index.php">الصفحة الرئيسية <span class="sr-only">(current)</span></a>
            </li>

            <li class="nav-item">
              <a class="nav-link" href="services b.php">الخدمات</a>
            </li>

            <li class="nav-item">
              <a class="nav-link" href="contact.php">تواصل معنا</a>
            </li>

            <?php if (isset($_SESSION['User_ID'])): ?>
              <li class="nav-item">
                <a class="nav-link" href="Serv.php">
                  <strong>حجوزاتي</strong>
                </a>
              </li>
            <?php endif; ?>

            <?php if (isset($_SESSION['Admin_ID'])): ?>
              <li class="nav-item">
                <a class="nav-link" href="manage.php">لوحة الإدارة</a>
              </li>
            <?php endif; ?>

            <?php if (isset($_SESSION['User_ID']) || isset($_SESSION['Admin_ID'])): ?>
              <li class="nav-item">
                <a class="nav-link text-danger" href="logout_page.php">
                  <strong>تسجيل الخروج</strong>
                </a>
              </li>
            <?php else: ?>
              <li class="nav-item">
                <a class="nav-link text-success" href="login_page.php">
                  <strong>تسجيل الدخول</strong>
                </a>
              </li>
            <?php endif; ?>

          </ul>
        </div>

        <div class="custom_menu-btn">
          <button onclick="openNav()">
            <span class="s-1"></span>
            <span class="s-2"></span>
            <span class="s-3"></span>
          </button>
        </div>

        <div id="myNav" class="overlay">
          <div class="overlay-content">
            <a href="index.php">الصفحة الرئيسية</a>
            <a href="services b.php">الخدمات</a>
            <a href="contact.php">تواصل معنا</a>

            <?php if (isset($_SESSION['User_ID'])): ?>
              <a href="my_reservations.php">حجوزاتي</a>
            <?php endif; ?>

            <?php if (isset($_SESSION['Admin_ID'])): ?>
              <a href="manage.php">لوحة الإدارة</a>
            <?php endif; ?>

            <?php if (isset($_SESSION['User_ID']) || isset($_SESSION['Admin_ID'])): ?>
              <a href="logout_page.php">تسجيل الخروج</a>
            <?php else: ?>
              <a href="login_page.php">تسجيل الدخول</a>
            <?php endif; ?>
          </div>
        </div>

      </nav>
    </div>
  </header>
</div>