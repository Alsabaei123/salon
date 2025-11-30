<?php
include "database.php";
session_start();

$arr = [];
$sql = "SELECT * FROM service";
$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $arr[] = $row;
    }
}

// ADD SERVICE
if (isset($_POST["AddSer"])) {
    if (isset($_FILES["uploadimage"]) && $_FILES["uploadimage"]["error"] === 0) {
        $filename = $_FILES["uploadimage"]["name"];
        $filetype = $_FILES["uploadimage"]["type"];
        $filesize = $_FILES["uploadimage"]["size"];
        $filedata = file_get_contents($_FILES["uploadimage"]["tmp_name"]);

        $allowed_types = ["image/jpeg", "image/png", "image/gif"];
        $max_size = 5 * 1024 * 1024;

        if (in_array($filetype, $allowed_types) && $filesize <= $max_size) {
            $filedata = mysqli_real_escape_string($conn, $filedata);
            $service_name = mysqli_real_escape_string($conn, $_POST["Service_Name"]);
            $service_price = mysqli_real_escape_string($conn, $_POST["Service_Price"]);

            $sql = "INSERT INTO service (Service_Name, Service_Price, Service_Image)
                    VALUES ('$service_name', '$service_price', '$filedata')";

            if (mysqli_query($conn, $sql)) {
                echo "<script>alert('Service added successfully'); window.location='manage.php';</script>";
            }
        }
    }
}

// UPDATE SERVICE
if (isset($_POST["UpdateSer"])) {
    $id = mysqli_real_escape_string($conn, $_POST["edit_id"]);
    $name = mysqli_real_escape_string($conn, $_POST["edit_name"]);
    $price = mysqli_real_escape_string($conn, $_POST["edit_price"]);

    if (!empty($_FILES['edit_image']['name'])) {
        $image = file_get_contents($_FILES['edit_image']['tmp_name']);
        $image = mysqli_real_escape_string($conn, $image);

        $sql = "UPDATE service SET 
                Service_Name='$name',
                Service_Price='$price',
                Service_Image='$image'
                WHERE Service_Id='$id'";
    } else {
        $sql = "UPDATE service SET 
                Service_Name='$name',
                Service_Price='$price'
                WHERE Service_Id='$id'";
    }

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('تم التحديث بنجاح'); window.location='manage.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <title>FAB SALON</title>
    <link rel="stylesheet" href="css/bootstrap.css" />
    <link rel="stylesheet" href="css/style.css" />
    <link rel="stylesheet" href="css/Service_b.css" />
<style>
.action-btn {
  padding: 10px 16px;
  border-radius: 8px;
  border: none;
  cursor: pointer;
  font-size: 14px;
}
.edit-btn {
  background: #4ecdc4;
  color: #fff;
}
.delete-btn {
  background: #ff6b6b;
  color: #fff;
  text-decoration: none;
}

.olay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0,0,0,0.6);
  display: none;
  justify-content: center;
  align-items: center;
  z-index: 999;
}

.olay.m_width {
  display: flex;
}

.olay-content {
  background: #fff;
  padding: 25px;
  border-radius: 15px;
  width: 100%;
  max-width: 400px;
  position: relative;
}

.olay-content form input,
.olay-content form button {
  width: 100%;
  margin-bottom: 12px;
  padding: 10px;
  border-radius: 8px;
  border: 1px solid #ccc;
}

.current-img-box {
  text-align: center;
  margin-bottom: 15px;
}

.current-img-box img {
  max-width: 100%;
  height: 180px;
  object-fit: cover;
  border-radius: 10px;
  border: 2px solid #eee;
}

.close-btn-modal {
  position: absolute;
  top: 10px;
  left: 10px;
  background:#ff6b6b;
  color:#fff;
  border:none;
  border-radius:50%;
  width:32px;
  height:32px;
  font-size:18px;
  cursor:pointer;
  line-height: 30px;
}
</style>
</head>
<body>

<?php include("header.php"); ?>

<section class="shop_section layout_padding">
    <div class="container">
        <div class="heading_container heading_center">
            <h2>معلومات الخدمات</h2>
            <button onclick="toggleAdd()" id="buynow">إضافة خدمة</button>
        </div>

        <div class="row">
            <?php foreach ($arr as $service): ?>
                <?php
                $id = $service['Service_Id'];
                $name = htmlspecialchars($service['Service_Name']);
                $price = htmlspecialchars($service['Service_Price']);
                $img = base64_encode($service['Service_Image']);
                ?>
                <div class="col-sm-6 col-md-4 col-lg-3">
                    <div class="box">
                        <div class="img-box">
                            <img src="data:image/jpeg;base64,<?php echo $img; ?>">
                        </div>
                        <div class="detail-box">
                            <h6><?php echo $name; ?></h6>
                            <h6>السعر: <span><?php echo $price; ?> ر.س</span></h6>
                        </div>

                        <div style="display:flex; gap:10px; justify-content:center; margin-top:15px;">
                            <button class="action-btn edit-btn" onclick='openEditModal(<?php echo json_encode([
                                "id" => $id,
                                "name" => $name,
                                "price" => $price,
                                "image" => $img
                            ]); ?>)'>تعديل</button>

                            <a class="action-btn delete-btn" href="delete.php?id=<?php echo $id; ?>"
                               onclick="return confirm('هل أنت متأكد من الحذف؟')">حذف</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ADD MODAL -->
<div id="addModal" class="olay">
    <div class="olay-content">
        <button type="button" class="close-btn-modal" onclick="closeAddModal()">×</button>
        <form method="post" enctype="multipart/form-data">
            <h4 style="text-align:center; margin-bottom:15px;">إضافة خدمة</h4>
            <input type="text" name="Service_Name" placeholder="اسم الخدمة" required>
            <input type="text" name="Service_Price" placeholder="السعر" required>
            <input type="file" name="uploadimage" required>
            <button name="AddSer">حفظ</button>
        </form>
    </div>
</div>

<!-- EDIT MODAL -->
<div id="editModal" class="olay">
    <div class="olay-content">
        <button type="button" class="close-btn-modal" onclick="closeEditModal()">×</button>
        <form method="post" enctype="multipart/form-data">
            <h4 style="text-align:center; margin-bottom:15px;">تعديل الخدمة</h4>

            <input type="hidden" name="edit_id" id="edit_id">
            <input type="text" name="edit_name" id="edit_name" placeholder="اسم الخدمة" required>
            <input type="text" name="edit_price" id="edit_price" placeholder="السعر" required>

            <div class="current-img-box">
                <p style="margin-bottom:8px;">الصورة الحالية</p>
                <img id="currentImgPreview">
            </div>

            <input type="file" name="edit_image">
            <button name="UpdateSer">تحديث</button>
        </form>
    </div>
</div>

<script>
function toggleAdd() {
    document.getElementById('addModal').classList.toggle('m_width');
}

function closeAddModal() {
    document.getElementById('addModal').classList.remove('m_width');
}

function closeEditModal() {
    document.getElementById('editModal').classList.remove('m_width');
}

function openEditModal(data) {
    document.getElementById('edit_id').value = data.id;
    document.getElementById('edit_name').value = data.name;
    document.getElementById('edit_price').value = data.price;
    document.getElementById('currentImgPreview').src = 'data:image/jpeg;base64,' + data.image;
    document.getElementById('editModal').classList.add('m_width');
}

// اغلاق المودل عند الضغط خارج المحتوى
window.onclick = function(e) {
    const addModal = document.getElementById('addModal');
    const editModal = document.getElementById('editModal');

    if (e.target === addModal) {
        closeAddModal();
    }
    if (e.target === editModal) {
        closeEditModal();
    }
}
</script>

</body>
</html>
