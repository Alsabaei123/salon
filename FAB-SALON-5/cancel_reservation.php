<?php
session_start();
include "database.php";

if (!isset($_SESSION['User_ID'])) {
    header("Location: login_page.php");
    exit();
}

if (isset($_GET['id'])) {
    $res_id = (int)$_GET['id'];
    $cust_id = (int)$_SESSION['User_ID'];

    $stmt = $conn->prepare("DELETE FROM reservation WHERE Reservation_Id = ? AND Customer_Id = ?");
    $stmt->bind_param("ii", $res_id, $cust_id);

    if ($stmt->execute()) {

        echo "<script>alert('تم إلغاء الحجز بنجاح'); window.location='index.php';</script>";    } else {
        echo "<script>alert('حدث خطأ أثناء الإلغاء'); history.back();</script>";
    }
    $stmt->close();
}
