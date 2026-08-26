<?php
//start sesstion
session_start();
//ถ้าไม่มีการ Login เข้าสู่ระบบ ให้ไป login ก่อน
if(!isset($_SESSION["user_id"])){
header('location:login.php');
die();
}
else{
$user = $_SESSION["user_id"];
}
//ตรวจสอบค่าว่ามี id หรือไม่
if(isset($_GET["id"])){
$id = $_GET["id"];
}
else{
//เชื่อมต่อฐานข้อมูล
require('connect.php');
$sql = "SELECT MAX(orders.order_id) as order_id FROM dbtheshop.orders WHERE
order_user = '$user' ";
$result = mysqli_query($conn, $sql) or die("Error Query [" . $sql . "]");
$rows = mysqli_num_rows($result);
if ($rows != 0) {
$cols = mysqli_fetch_assoc($result);
//set ค่า ID
$id = $cols["order_id"];
}
else{
$id = 0;
}
//คืนค่าหน่วยความจ า
mysqli_free_result($result);
mysqli_close($conn);
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<!-- Responsive View -->
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>ตระกร้าสินค้า</title>
<!-- Bootstrap -->
<link href="dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container">
<!-- ส่วนแสดงเนื้อหา -->
<h2 class="text-left">รายการสั่งซื้อ order=<?php echo $id ; ?></h2>
<!-- ถ้า มีข้อมูลในตระกร้าสินค้า -->
<?php if ($id != 0) { ?>
<div class="row">
<div class="col-sm-12">
<div class="table-responsive">
<table class="table table-striped">
<thead>
<tr>
    <th>#</th>
<th>รูปสินค้า</th>
<th>รหัสสินค้า</th>
<th>ชื่อสินค้า</th>
<th>ราคาต่อหน่วย</th>
<th>จ านวน</th>
<th>ราคารวม</th>
<th></th>
</tr>
</thead>
<tbody>
<?php
//เชื่อมต่อฐานข้อมูล
require('connect.php');
//SQL แสดงผลข้อมูล
$sql = "SELECT * FROM orders a
LEFT JOIN product b ON a.order_code = b.ProId
WHERE a.order_user = '$user'
AND a.order_id = '$id' ";
$objQuery = mysqli_query($conn, $sql) or die("Error Query [" . $sql . "]");
//ก าหนดล าดับที่แถวเริ่มต้น
$i = 1;
$total_price = 0;
$total_qty = 0;
//เริ่มต้น Loop
while($objResult = mysqli_fetch_assoc($objQuery)) {
?>
<tr>
<td><?php echo $i++; ?></td>
<td>
<img src="<?php echo "Proimg/" . $objResult["ProImg"]; ?>" width="150px">
</td>
<td><?php echo $objResult["ProId"]; ?></td>
<td><?php echo $objResult["ProName"]; ?></td>
<td><?php echo $objResult["order_price"]; ?></td>
<td><?php echo $objResult["order_qty"]; ?></td>
<td><?php echo number_format ($objResult["order_price"] *
$objResult["order_qty"], 2); ?></td>
<td></td>
</tr>
<?php
//บวกสะสม จ านวนราคา
$total_price = $total_price + ($objResult["order_price"] * $objResult["order_qty"]);
//บวกสะสมค่า จ านวนสินค้า
$total_qty = $total_qty + $objResult["order_qty"];
} //end While
mysqli_free_result($objQuery); //คืนค่าหน่วยความจ า
mysqli_close($conn); // ปิดฐานข้อมูล
?>
</tbody>
<tfoot>
<tr>
<th></th>
<th></th>
<th></th>
<th></th>
<th>รวมราคา</th>
<th><?php echo $total_qty; ?></th>
<th><?php echo number_format($total_price, 2); ?></th>
<th></th>
</tr>
</tfoot>
</table>
</div>
<div class="text-right">
<a href="order_user.php" class="btn btn-danger">กลับเมนู</a>
</div>
</div>
</div>
<?php } ?>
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
