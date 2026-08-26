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
} }
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<!-- Responsive View -->
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>แก้ไขข้อมูลสินค้า</title>
<!-- Bootstrap -->
<link href="dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container">
<?php
//เชื่อมต่อฐานข้อมูล
require('connect.php');
//คิวรี่ข้อมูลที่ต้องการแก้ไข
$sql = 'SELECT * FROM product WHERE ProId = "' .
mysqli_escape_string($conn, $_GET["id"]) . '";';
$objQuery = mysqli_query($conn, $sql) or die("Error Query [" . $sql . "]");
$objResult = mysqli_fetch_assoc($objQuery);
?>
<h2 class="text-center">ปรับปรุงข้อมูลสินค้า</h2>
<!-- ถ้ามีการใช้งาน Input Type "File" จะต้องเพิ่ม Attribute ที่แท็ก form ด้วย
enctype="multipart/form-data" -->
<form action="updatedata.php" method="post" name="Product"
enctype="multipart/form-data">
<div class="form-group row">
<label class="col-sm-2 col-form-label">ประเภทสินค้า :</label>
<div class="col-sm-10">
<select name="Catid" class="form-control" required="">
<?php
$sql = 'SELECT Catid FROM category;';
$query = mysqli_query($conn, $sql) or die("Error Query [" . $sql . "]");
while ($result = mysqli_fetch_assoc($query)) {
//ตรวจสอบว่า Catid แก้ไข = Catid
if ($objResult["Catid"] == $result["Catid"]) {
echo '<option value=' . $result["Catid"] . ' selected="selected">' . $result["Catid"] .
'</option>';
} else {
echo '<option value=' . $result["Catid"] . '>' . $result["Catid"] . '</option>';
}
} //end While
mysqli_free_result($query); //คืนค่าหน่วยความจ า
?>
</select>
</div>
</div>

<div class="form-group row">
<label class="col-sm-2 col-form-label">รหัสสินค้า : </label>
<div class="col-sm-10">
<input type="hidden" name="ProId_before" value="<?php echo $objResult["ProId"];
?>">
<input type="text" name="ProId" class="form-control" value="<?php echo
$objResult["ProId"]; ?>" required>
</div>
</div>

<div class="form-group row">
<label class="col-sm-2 col-form-label">ชื่อสินค้า : </label>
<div class="col-sm-10">
<input type="text" name="ProName" class="form-control" value="<?php echo
$objResult["ProName"]; ?>" required>
</div>
</div>
<div class="form-group row">
<label class="col-sm-2 col-form-label">รายละเอียดสินค้า : </label>
<div class="col-sm-10">
<textarea name="ProDetail" rows="5" class="form-control" required><?php echo
$objResult["ProDetail"]; ?></textarea>
</div>
</div>
<div class="form-group row">
<label class="col-sm-2 col-form-label">ราคาสินค้า : </label>
<div class="col-sm-10">
<input type="text" name="ProPrice" class="form-control" value="<?php echo
$objResult["ProPrice"]; ?>" required>
</div>
</div>
<div class="form-group row">
<label class="col-sm-2 col-form-label">จ านวนสินค้า : </label>
<div class="col-sm-10">
<input type="text" name="ProQty" class="form-control" value="<?php echo
$objResult["ProQty"]; ?>" required>
</div>
</div>
<div class="form-group row">
<label class="col-sm-2 col-form-label">ภาพสินค้า : </label>
<div class="col-sm-10">
<input type="file" name="ProImg" class="form-control">
</div>
</div>

<div class="form-group row">
<label class="col-sm-2 col-form-label">วันที่เพิ่มสินค้า : </label>
<div class="col-sm-10">
<input type="text" name="ProDate" class="form-control" value="<?php echo
date("d/m/Y", strtotime($objResult["ProDate"])); ?>" required>
</div>
</div>
<div class="form-group row">
<div class="col-sm-2"></div>
<div class="col-sm-10 text-right">
<button type="submit" class="btn btn-primary">แก้ไขข้อมูลสินค้า
</button>
</div>
</div>
</form>
<?php
mysqli_free_result($objQuery); //คืนค่าหน่วยความจ า
mysqli_close($conn); // ปิดฐานข้อมูล
echo "<center>";
echo "<hr>";
echo "<a href = Adminmenu.php>กลับหน้าเมนูหลัก</a>";
echo "<br>";
echo "<b>@THE SHOP";
echo "<br><br>";
?>
</div>
</body>
</html>