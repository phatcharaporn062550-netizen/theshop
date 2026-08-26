<?php
session_start();
//ถ้ามีการ Login แล้ว ให้ไป index
if(isset($_SESSION["user_id"])){
header('location:index.php');
die();
} ?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<!-- Responsive View -->
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>เข้าสู่ระบบงาน</title>
<!-- Bootstrap -->
<link href="dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container">
<!-- ส่วนแสดงเนื้อหา -->
<h2 class="text-center">เข้าสู่ระบบ ร้าน THE SHOP</h2>
<div class="row">
<div class="col-sm-12">
<form action="login_check.php" method="POST" class="form-horizontal">
<div class="form-group">
<label class="col-sm-3 control-label">Username</label>
<div class="col-sm-6">
<input type="text" class="form-control" name="user_id" placeholder="Username"
required>
</div>
</div>
<div class="form-group">
<label class="col-sm-3 control-label">Password</label>
<div class="col-sm-6">
<input type="password" class="form-control" name="user_pass"
placeholder="Password" required>
</div>
</div>
<div class="form-group">
<div class="col-sm-offset-3 col-sm-6">
<button type="submit" class="btn btn-primary">เข้าสู่ระบบงาน</button>
<a href="index.php" class="btn btn-danger">กลับหน้าเมนูหลัก</a>
</div>
</div>
</form>
</div>
</div>
</div>
</body>
</html>
