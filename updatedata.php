<?php
require('connect.php');
// escape_string ป้องกัน SQL Injection
$update_ID = mysqli_escape_string($conn,$_POST['ProId']);
$ProId = mysqli_escape_string($conn,$_POST['ProId_before']);
$ProName = mysqli_escape_string($conn,$_POST['ProName']);
$ProDetail = mysqli_escape_string($conn,$_POST['ProDetail']);
$ProPrice = mysqli_escape_string($conn,$_POST['ProPrice']);
$ProQty = mysqli_escape_string($conn,$_POST['ProQty']);

$ProDate = mysqli_escape_string($conn,date('Y-m-
d',strtotime($_POST['ProDate'])));

$Catid = mysqli_escape_string($conn,$_POST['Catid']);
//ถ้ามีการเปลี่ยนแปลง รหัสสินค้า
if($ProId != $update_ID) {
$sql = "SELECT * FROM product WHERE ProId = '$update_ID'";
$objQuery = mysqli_query($conn, $sql);
//Check Row
$rows = mysqli_num_rows($objQuery);
}
else{ $rows = 0 ;
}
//ถ้ามีค่า
if($rows > 0){
echo "กรอกรหัสสินค้าซ้ า";
}
else{
$upd = "UPDATE product SET ProName = '$ProName',

ProDetail = '$ProDetail',
ProPrice = '$ProPrice',
ProQty = '$ProQty',
ProDate = '$ProDate',
catid = '$Catid' ,
ProId = '$update_ID'
WHERE ProId = '$ProId'";
$objQuery = mysqli_query($conn, $upd);
echo "<center>";
//ตรวจสอบการคิวรี่
if ($objQuery) {
echo "ข้อมูล " . $update_ID . " ถูกปรับปรุง.";
} else {
echo "Error : Update";
}
//ถ้า Input File ส่งค่ามา
if(!empty($_FILES['ProImg']['name'])){

// ตั้งชื่อไฟล์
$ProImg = $_FILES['ProImg']['name'];
// ตั้งชื่อที่อยู่จัดเก็บไฟล์
$file_path_db = "Proimg/".$ProImg;
// อัพโหลดไฟล์ไปจัดเก็บบนไดเรคทอรี่
move_uploaded_file($_FILES['ProImg']['tmp_name'],$file_path_db);
$img = "UPDATE product SET Proimg = '$ProImg' WHERE ProId = '$update_ID'";
$result = mysqli_query($conn, $img);
}
} //end else
mysqli_close($conn); // ปิดฐานข้อมูล
echo "<br><br>";
echo "<a href = Adminmenu.php> กลับหน้าจัดการข้อมูลสินค้า</a>";
?>