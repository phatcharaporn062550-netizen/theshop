<?php
//start sesstion
session_start();
//ถ้าไม่มีการ Login เข้าสู่ระบบ ให้ไป login ก่อน
if(!isset($_SESSION["user_id"])){
header('location:login.php');
die();
}
//ถ้าไม่ใช่ admin
if(isset($_SESSION["user_id"])){
if($_SESSION["user_status"] != 1){
header('location:index.php');
die();
} } ?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<!-- Responsive View -->
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>เพิ่ม ลบ แก้ไข ข้อมูล</title>
<!-- Bootstrap -->
<link href="dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container-fluid">
<!-- ส่วนแสดงเนื้อหา -->
<h2 class="text-center">รายการสินค้า ร้าน THE SHOP</h2>
<a href="insert.php" class="btn btn-success">เพิ่มข้อมูล</a>
<div class="table-responsive">
<table class="table table-striped">
<thead>
<tr>
<th>แก้ไข</th>
<th>ลบ</th>
<th>ที่</th>
<th>ประเภทสินค้า</th>
<th>รหัสสินค้า</th>
<th>ชื่อสินค้า</th>
<th>รายละเอียดสินค้า</th>
<th>ราคาสินค้า</th>
<th>จ านวนสินค้า</th>
<th>ภาพสินค้า</th>
<th>วันที่เพิ่มสินค้า</th>
</tr>
</thead>
<tbody>
<?php
//เชื่อมต่อฐานข้อมูล
require('connect.php');
//SQL แสดงผลข้อมูล
$sql = 'SELECT category.CatName, product.*
FROM category, product
WHERE category.Catid = product.Catid
ORDER BY CatName ASC;';
$objQuery = mysqli_query($conn, $sql) or die("Error Query [" . $sql . "]");
//ก าหนดล าดับที่แถวเริ่มต้น
$i = 1;
//เริ่มต้น Loop
while ($objResult = mysqli_fetch_assoc($objQuery)) {
?>
<tr>
    <td><a href="update.php?id=<?php echo $objResult["ProId"]; ?>"
class="btn btn-info">แก้ไข</a></td>
<td><a href="deletedata.php?id=<?php echo $objResult["ProId"]; ?>"
class="btn btn-danger">ลบ</a></td>
<td><?php echo $i++; ?></td>
<td><?php echo $objResult["CatName"]; ?></td>
<td><?php echo $objResult["ProId"]; ?></td>
<td><?php echo $objResult["ProName"]; ?></td>
<td><?php echo $objResult["ProDetail"]; ?></td>
<td><?php echo $objResult["ProPrice"]; ?></td>
<td><?php echo $objResult["ProQty"]; ?></td>
<td>
<img src="<?php echo "Proimg/" . $objResult["ProImg"]; ?>"
width="200px">
</td>
<td><?php echo $objResult["ProDate"]; ?></td>
</tr>
<?php
} //end While
mysqli_free_result($objQuery); //คืนค่าหน่วยควาจ า
mysqli_close($conn); // ปิดฐานข้อมูล
?>
</tbody>
</table>
</div>
<?php
echo "<center>";
echo "<hr>";
echo "<a href = index.php>กลับหน้าเมนูหลัก</a>";
echo "<br>";
echo "<b>@THE SHOP";
echo "<br><br>";
?>
</div>
</body>
</html>