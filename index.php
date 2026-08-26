<?php
//start Session
session_start();
//เชื่อมต่อฐานข้อมูล
require('connect.php');
//set status Alert
$status = '';
//ถ้ามีการ Submit Form และส่งค่า Method POST
if (isset($_POST["code"]) && $_POST["code"] != "") {
//set รหัสสินค้า
$code = $_POST["code"];
$result = mysqli_query($conn, "SELECT * FROM `product` WHERE
`ProId`='$code'");
$cols = mysqli_fetch_assoc($result);
$code = $cols['ProId'];
$name = $cols['ProName'];
$price = $cols['ProPrice'];
$image = $cols['ProImg'];
$max = $cols['ProQty'];
//คืนค่าหน่วยความจ า
mysqli_free_result($result);
//เก็บค่ารหัสสินค้าใส่ ตัวแปร array
$cartArray = array(
$code => array(
'code' => $code,
'name' => $name,
'get_qty' => 1,
'max_qty' => $max,
'price' => $price,
'image' => $image,
)
);
//ถ้าตัวแปร SESSION เป็นค่าว่าง ให้เพิ่ม ตัวแปร array ใส่
if (empty($_SESSION["shopping_cart"])) {
$_SESSION["shopping_cart"] = $cartArray;
$status = '<div class="alert alert-success" role="alert"> เพิ่มสินค้าในตระกร้า </div>';
}
//ถ้าตัวแปร SESSION มีค่าอยู่แล้ว
else {
//ก าหนดตัวแปร Array Key
$array_keys = array_keys($_SESSION["shopping_cart"]);
//ตรวจสอบค่า Key ถ้าตรงกันกับ PosT รหัสสินค้า ให้บวกจ านวนเพิ่ม 1 จ านวน
if (in_array($_POST["code"], $array_keys)) {
$_SESSION["shopping_cart"][$code]['get_qty'] =
$_SESSION["shopping_cart"][$code]['get_qty'] + 1;
$status = '<div class="alert alert-success" role="alert"> เพิ่มจ านวนสินค้าในตระกร้า
</div>';
}
//ถ้า Key ไม่ซ้ า ให้รวม ตัวแปร Array ใส่ตัวแปร Session
else {
$_SESSION["shopping_cart"] = array_merge(
$_SESSION["shopping_cart"],
$cartArray
);
$status = '<div class="alert alert-success" role="alert"> เพิ่มจ านวนสินค้าในตระกร้า
</div>';
} //end else
} //end else
} //end else
//ตรวจสอบ SESSION ถ้ามีค่า
if (!empty($_SESSION["shopping_cart"])) {
//นับจ านวน Array Key
$cart_count = '<span class="badge">' .
count(array_keys($_SESSION["shopping_cart"])) . '</span>';
} else {
$cart_count = '';
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<!-- Responsive View -->
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>รายการสินค้า</title>
<!-- Bootstrap -->
<link href="dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container">
<!-- ส่วนแสดงเนื้อหา -->
<h2>รายการสินค้า ร้าน THE SHOP </h2>
<div class="row">
<div class="col-sm-12">
<a href="cart.php" class="btn btn-danger">ตะกร้าสินค้า <?php echo $cart_count;
?></a>
<!-- ถ้า Status = Admin และ มีการ Login เข้าระบบแล้ว -->
<?php if(isset($_SESSION["user_id"])){ ?>
<?php if($_SESSION["user_status"] == 1 ){ ?>
<a href="order.php" class="btn btn-info">รายการสินค้า </a>
<a href="Adminmenu.php" class="btn btn-primary">เพิ่ม แก้ไข ลบ</a>
<?php } ?>
<?php } ?>
<!-- ถ้ามีการ Login เข้าระบบแล้ว -->
<?php if(isset($_SESSION["user_id"])){ ?>
<div class="pull-right ">
ยินดีต้อนรับ, คุณ<?php echo $_SESSION["user_name"] ; ?>
<a href="order_user.php" class="btn btn-warning">ประวัติสั่งซื้อ</a>
<a href="logout.php" class="btn btn-danger">ออกจากระบบ</a>
</div>
<?php } ?>
<!-- ถ้ายังไม่ Login เข้าระบบ -->
<?php if(!isset($_SESSION["user_id"])){ ?>
<div class="pull-right ">
<a href="login.php" class="btn btn-success">เข้าสู่ระบบ</a>
</div>
<?php } ?>
</div>
</div>
<br>
<div class="row">
<div class="col-sm-12"><?php echo $status; ?></div>
</div>
<div class="row">
<div class="col-sm-12">
<div class="table-responsive">
<table class="table table-striped">
<thead>
    <tr>
<th>ที่</th>
<th>ประเภทสินค้า</th>
<th>รหัสสินค้า</th>
<th>ชื่อสินค้า</th>
<th>รายละเอียดสินค้า</th>
<th>ราคาสินค้า</th>
<th>จำนวนสินค้า</th>
<th>ภาพสินค้า</th>
<th></th>
</tr>
</thead>
<tbody>
<?php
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
<td>
<!-- ฟอร์มตะกร้าสินค้า -->
<form method="post" action="">
<input type="hidden" name="code" value="<?php echo
$objResult["ProId"]; ?>">
<button type="submit" class="btn btn-info">ใส่ตะกร้า</button>
</form>
<!-- ฟอร์มตะกร้าสินค้า -->
</td>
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
echo "<hr>";
echo "<br>";
echo "<b>@THE SHOP";
echo "<br><br>";
?>
</div>
</body>
</html>