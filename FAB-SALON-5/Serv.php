<?php
include "database.php";
session_start();

if (!isset($_SESSION['User_ID'])) {
    echo "<script>alert('الرجاء تسجيل الدخول أولاً'); window.location='login.php';</script>";
    exit();
}

$customer_id = (int)$_SESSION['User_ID'];

$sql = "SELECT r.Reservation_Id, r.Res_Date,
               s.Service_Name, s.Service_Price, s.Service_Image
        FROM reservation r
        JOIN service s ON r.Service_Id = s.Service_Id
        WHERE r.Customer_Id = ?
        ORDER BY r.Res_Date DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $customer_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8">
  <title>حجوزاتي - FAB SALON</title>
  <link rel="stylesheet" href="css/bootstrap.css">
  <link rel="stylesheet" href="css/style.css">
  <style>
    body { background-color: #f8f9fa; }
    .page-title { font-weight: bold; color: #5a2d82; margin-bottom: 30px; }
    .table img { width: 80px; height: 80px; object-fit: cover; border-radius: 8px; }
    .no-reservations { text-align: center; padding: 50px; color: #666; font-size: 1.2rem; }
    .btn-cancel { background-color: #dc3545; color: white; }
    .btn-cancel:hover { background-color: #c82333; }
  </style>
</head>
<body>

<?php include "header.php"; ?>

<section class="layout_padding">
  <div class="container">
    <h2 class="text-center page-title">حجوزاتي</h2>

    <?php if ($result->num_rows > 0): ?>
      <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
          <thead class="table-dark">
            <tr>
              <th>صورة الخدمة</th>
              <th>اسم الخدمة</th>
              <th>السعر</th>
              <th>تاريخ الحجز</th>
              <th>الحالة</th>
              <th>إجراء</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
              <tr>
                <td>
                  <img src="data:image/jpeg;base64,<?= base64_encode($row['Service_Image']) ?>" alt="<?= htmlspecialchars($row['Service_Name']) ?>">
                </td>
                <td><?= htmlspecialchars($row['Service_Name']) ?></td>
                <td><?= number_format($row['Service_Price']) ?> ر.س</td>
                <td><?= date('d/m/Y - h:i A', strtotime($row['Res_Date'])) ?></td>
                <td><span class="badge bg-success">محجوزة</span></td>
                <td>
                  <button class="btn btn-sm btn-cancel" 
                          onclick="if(confirm('هل أنت متأكد من إلغاء هذا الحجز؟')) 
                                   window.location='cancel_reservation.php?id=<?= $row['Reservation_Id'] ?>';">
                    إلغاء الحجز
                  </button>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <div class="no-reservations">
        <h4>لا توجد حجوزات حالياً</h4>
        <p>يمكنك تصفح <a href="services.php">الخدمات</a> واختيار ما يناسبك</p>
      </div>
    <?php endif; ?>

  </div>
</section>


<script src="js/bootstrap.js"></script>
</body>
</html>

<?php
$stmt->close();
$conn->close();
?>