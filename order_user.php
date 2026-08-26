<?php
//start sesstion
session_start();
//ถ้าไม่มีการ Login เข้าสู่ระบบ ให้ไป login ก่อน
if(!isset($_SESSION["user_id"])){
header('location:login.php');
die();
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<!-- Responsive View -->
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>รายการสั่งซื้อ</title>
<!-- Bootstrap -->
<link href="dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container">
<!-- ส่วนแสดงเนื้อหา -->
 <h2 class="text-left">ประวัติสั่งซื้อสินค้า</h2>
<div class="row">
<div class="col-sm-12">
<a href="index.php" class="btn btn-danger text-left">หน้าหลัก</a>
<!-- <a href="Adminmenu.php" class="btn btn-primary text-right">เพิ่ม แก้ไข ลบ</a> -
->
<!-- ถ้ามีการ Login เข้าระบบแล้ว -->
<?php if(isset($_SESSION["user_id"])){ ?>
<div class="pull-right ">
ยินดีต้อนรับ, คุณ<?php echo $_SESSION["user_name"] ; ?>
<a href="order_user.php" class="btn btn-warning">ประวัติสั่งซื้อ</a>
<a href="logout.php" class="btn btn-danger">ออกจากระบบ</a>
</div>
<?php } ?>
</div>
</div>
<div class="row">
<div class="col-sm-12">
<div class="table-responsive">
<table class="table table-striped">
<thead>
<tr>
<th>ล าดับ</th>
<th>รหัสสั่งซื้อ</th>
<th>วันที่สั่งซื้อ</th>
<th>รายการที่สั่งซื้อ</th>
<th>จ านวนเงิน</th>
<th></th>
</tr>
</thead>
<tbody>
<?php
//เชื่อมต่อฐานข้อมูล
require('connect.php');
//SQL แสดงผลข้อมูล
$sql = "SELECT a.order_id,
a.order_date,
(SELECT GROUP_CONCAT(c.order_name SEPARATOR', ') FROM orders c WHERE
a.order_id = c.order_id) as order_list ,
( SELECT SUM(s.order_price * s.order_qty) FROM orders s WHERE a.order_id =
s.order_id) as order_sum
FROM orders a WHERE a.order_user = '".$_SESSION["user_id"]."'
GROUP BY a.order_id";
$objQuery = mysqli_query($conn, $sql) or die("Error Query [" . $sql . "]");
//ก าหนดล าดับที่แถวเริ่มต้น
$i = 1;
//เริ่มต้น Loop
while ($objResult = mysqli_fetch_assoc($objQuery)) {
?>
<tr>
<td><?php echo $i++; ?></td>
<td><?php echo $objResult["order_id"]; ?></td>
<td><?php echo date('d-m-Y',strtotime($objResult["order_date"])); ?></td>
<td><?php echo $objResult["order_list"]; ?></td>
<td><?php echo number_format($objResult["order_sum"], 2); ?></td>
<td><a href=order_detail.php?id=<?php echo $objResult["order_id"]; ?>
class="btn btn-info">ดูรายละเอียด</a></td>
</tr>
<?php
} //end While
mysqli_free_result($objQuery); //คืนค่าหน่วยความจ า
mysqli_close($conn); // ปิดฐานข้อมูล
?>
</tbody>
</table>
</div>
</div>
</div>
<?php
echo "<center>";
echo "<br><br>";
echo "<hr>";
echo "<a href='index.php'>กลับหน้าเมนูหลัก</a>";

echo "<br>";
echo "<b>@THE SHOP";
echo "<br><br>";
?>
</div>
</body>
</html>