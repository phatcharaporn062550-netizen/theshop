<?php
require('connect.php');
//รับค่า GET Method และท าการ Escape String ป้องกัน SQL Injection
$delete_ID = mysqli_escape_string($conn,$_GET['id']);
//คิวรี่รายการที่ต้องการลบ
$sql = 'SELECT * FROM product WHERE ProId = "' . mysqli_escape_string($conn,
$_GET["id"]) . '";';
$objQuery = mysqli_query($conn, $sql) or die("Error Query [" . $sql . "]");
//Check Rows
$rows = mysqli_num_rows($objQuery);
//ถ้ามีค่า
if($rows != 0){
$objResult = mysqli_fetch_assoc($objQuery);
@unlink("Proimg/".$objResult["ProImg"]); //ลบไฟล์ออกจาก ไดเรคทอรี่
//ลบข้อมูลออกจากตาราง
$sql = 'DELETE FROM product WHERE ProId = "' . $objResult["ProId"] . '";';
$objQuery = mysqli_query($conn, $sql);
echo "<center>";
if ($objQuery) {
echo "รหัสสินค้า " . $delete_ID . " ถูกลบ.";
} //end if
else {
echo "Error : Delete";
} //end else
} //end if
mysqli_close($conn); // ปิดฐานข้อมูล
echo "<br><br>";
echo "<a href = Adminmenu.php> กลับหน้าจัดการข้อมูลสินค้า</a>";
?>