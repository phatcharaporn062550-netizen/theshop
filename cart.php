<?php
//start Session
session_start();
//set status Alert
$status = '';
//ตรวจสอบถ้ามีการส่งค่า POST จาก FORM remove
if (isset($_POST['action']) && $_POST['action'] == "remove") {
//ตรวจสอบถ้า session มีข้อมูลเดิม
if (!empty($_SESSION["shopping_cart"])) {
//วนลูป ตัวแปร Session
foreach ($_SESSION["shopping_cart"] as $key => $value) {
//เปรียบเทียบค่า ถ้า key ตรงกับ POST
if ($_POST["code"] == $key) {
//ยกเลิกการใช้ตัวแปร session เฉพาะ key นั้น
unset($_SESSION["shopping_cart"][$key]);
//แสดงข้อความแจ้งเตือน
$status = '<div class="alert alert-danger" role="alert"> ลบรายการสินค้าแล้ว </div>';
} //end if
//ถ้าตัวแปร session มีค่าว่าง
if (empty($_SESSION["shopping_cart"])) {
//ยกเลิกการใช้ตัวแปร session
unset($_SESSION["shopping_cart"]);
//แสดงข้อความแจ้งเตือน
$status = '<div class="alert alert-danger" role="alert"> ลบรายการสินค้าแล้ว </div>';
} //end empty
} //end if foreach
} //end if empty
} //end if isset
//ตรวจสอบถ้ามีการส่งค่า POST จาก FORM change
if (isset($_POST['action']) && $_POST['action'] == "change") {
//วนลูป ตัวแปร Session
foreach ($_SESSION["shopping_cart"] as &$value) {
//เปรียบเทียบ ค่า key ว่าใน session ตรงกับ Post หรือไม่
if ($value['code'] === $_POST["code"]) {
//ก าหนดค่าในตัวแปร session
$value['get_qty'] = $_POST["qty"];
//แสดงข้อความแจ้งเตือน
$status = '<div class="alert alert-success" role="alert"> เปลี่ยนจ านวนสินค้า </div>';
break; //หยุดการท างานเมื่อเจอ key นั้น
} //end if
} //end if foreach
} //end if isset ?>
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
<h2 class="text-left">ตะกร้าสินค้า</h2>
<div class="row">
<div class="col-sm-12"><?php echo $status; ?></div>
</div>
<!-- ถ้า มีข้อมูลในตระกร้าสินค้า -->
 <?php if (!empty($_SESSION["shopping_cart"])) { ?>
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
//ก าหนดล าดับที่แถวเริ่มต้น
$i = 1;
$total_price = 0;
$total_qty = 0;
//เริ่มต้น Loop
foreach ($_SESSION["shopping_cart"] as $product) { ?>
<tr>
<td><?php echo $i++; ?></td>
<td>
<img src="<?php echo "Proimg/" . $product["image"]; ?>" width="150px">
</td>
<td><?php echo $product["code"]; ?></td>
<td><?php echo $product["name"]; ?></td>
<td><?php echo $product["price"]; ?></td>
<td>
<!-- กรณีกดปุ่มเพิ่มจ านวนรายการ + 1 -->
<form method="post" action="">
    <input type="hidden" name="code" value="<?php echo $product["code"] ?>">
<input type='hidden' name='action' value="change" />
<select name='qty' class='form-control' onChange="this.form.submit()">
<?php
//วนลูป option
for ($i = 1; $i <= $product["max_qty"]; $i++) {
//ถ้าตรงกับ session ให้ selected
if ($i == $product["get_qty"]) {
echo "<option value=\"$i\" selected >$i</option>";
} //end if
else {
echo "<option value=\"$i\" >$i</option>";
} //end else
} //end for
?>
</select>
</form>
</td>
<td><?php echo number_format($product["price"] * $product["get_qty"], 2);
?></td>
<td>
<!-- กรณีกดปุ่มเพิ่มจ านวนรายการ + 1 -->
<form method="post" action="">
<input type="hidden" name="code" value="<?php echo $product["code"] ?>">
<input type='hidden' name='action' value="remove" />
<button type="submit" class="btn btn-danger">ลบ</button>
</form>
</td>
</tr>
<?php
//บวกสะสม จ านวนราคา
$total_price = $total_price + ($product["price"] * $product["get_qty"]);
//บวกสะสมค่า จ านวนสินค้า
$total_qty = $total_qty + $product["get_qty"];
} //end Foreach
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
<a href="cart_clear.php" class="btn btn-warning">ล้างตระกร้า</a>
<a href="order_data.php" class="btn btn-primary">สั่งสินค้า</a>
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
echo "<br><br>"; ?>
</div>
</body>
</html>