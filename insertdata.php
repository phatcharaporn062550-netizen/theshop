<?php
require('connect.php'); //เชื่อมต่อฐานข้อมูล
//escape_string ป้องกัน SQL Injection
$Catid = mysqli_escape_string($conn,$_POST['Catid']);
$ProId = mysqli_escape_string($conn,$_POST['ProId']);
$ProName = mysqli_escape_string($conn,$_POST['ProName']);
$ProDetail = mysqli_escape_string($conn,$_POST['ProDetail']);
$ProPrice = mysqli_escape_string($conn,$_POST['ProPrice']);
$ProQty = mysqli_escape_string($conn,$_POST['ProQty']);
$ProDate = mysqli_escape_string($conn,$_POST['ProDate']);
$ProImg = $_FILES['ProImg']['name']; // ตั้งชื่อไฟล์
$file_path_db = "Proimg/" . $ProImg; // ตั้งชื่อที่อยู่จัดเก็บไฟล์
move_uploaded_file($_FILES['ProImg']['tmp_name'], $file_path_db); // อัพโหลดไฟล์ไปจัดเก็บบนไดเรคทอรี่
//เพิ่มข้อมูลลงฐานข้อมูล
$sql = "INSERT INTO product VALUES
('$Catid','$ProId','$ProName','$ProDetail','$ProPrice','$ProQty','$ProImg','$ProDate');";
$objQuery = mysqli_query($conn, $sql);
if ($objQuery) {
    echo "เพิ่มข้อมูลสินค้าสำเร็จ";
} else {
    echo "เพิ่มข้อมูลสินค้าไม่สำเร็จกลับไปกรอกข้อมูลให้ครบถ้วน";
}
mysqli_close($conn); // ปิดฐานข้อมูล
echo "<br><br>";
echo "<a href=Adminmenu.php>กลับหน้าจัดการรายการสินค้า</a>";
?>