<?php
//start sesstion
session_start();
//ถ้าไม่มีการ Login เข้าสู่ระบบ ให้ไป login ก่อน
if (!isset($_SESSION["user_id"])) {
    header('location:login.php');
    die();
}
//ถ้าไม่ใช่ admin
if (isset($_SESSION["user_id"])) {
    if ($_SESSION["user_status"] != 1) {
        header('location:index.php');
        die();
    }
}
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- Responsive View -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>เพิ่มข้อมูลสินค้า</title>
    <!-- Bootstrap -->
    <link href="dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container">
        <!-- ส่วนแสดงเนื้อหา -->
        <h2 class="text-center">เพิ่มข้อมูลสินค้า ร้าน THE SHOP</h2>
        <!-- ถ้ามีการใช้งาน Input Type "File" จะต้องเพิ่ม Attribute ที่แท็ก form ด้วย
enctype="multipart/form-data" -->
        <form action="insertdata.php" method="post" name="Theshop"
            enctype="multipart/form-data">
            <div class="form-group row">
                <label class="col-sm-2 col-form-label">ประเภทสินค้า :</label>
                <div class="col-sm-10">
                    <select name="Catid" class="form-control" required="">
                        <?php
                        //เชื่อมต่อฐานข้อมูล
                        require('connect.php');
                        $sql = 'SELECT Catid FROM category;';
                        $objQuery = mysqli_query($conn, $sql) or die("Error Query [" . $sql . "]");
                        while ($objResult = mysqli_fetch_assoc($objQuery)) {
                        ?>
                            <option value=<?php echo $objResult["Catid"]; ?>
                                selected="selected"><?php echo $objResult["Catid"]; ?></option>
                        <?php
                        } //end While
                        mysqli_free_result($objQuery); //คืนค่าหน่วยความจ า
                        mysqli_close($conn); // ปิดฐานข้อมูล
                        ?>
                    </select>
                </div>
            </div>
            <div class="form-group row">
                <label class="col-sm-2 col-form-label">รหัสสินค้า : </label>
                <div class="col-sm-10">
                    <input type="text" name="ProId" class="form-control" required>
                </div>
            </div>
            <div class="form-group row">
                <label class="col-sm-2 col-form-label">ชื่อสินค้า : </label>
                <div class="col-sm-10">
                    <input type="text" name="ProName" class="form-control" required>
                </div>
            </div>
            <div class="form-group row">
                <label class="col-sm-2 col-form-label">รายละเอียดสินค้า : </label>
                <div class="col-sm-10">
                    <textarea name="ProDetail" rows="5" class="form-control"
                        required></textarea>
                </div>
            </div>
            <div class="form-group row">
                <label class="col-sm-2 col-form-label">ราคาสินค้า : </label>
                <div class="col-sm-10">
                    <input type="text" name="ProPrice" class="form-control" required>
                </div>
            </div>

            <div class="form-group row">
                <label class="col-sm-2 col-form-label">จ านวนสินค้า : </label>
                <div class="col-sm-10">
                    <input type="text" name="ProQty" class="form-control" required>
                </div>
            </div>
            <div class="form-group row">
                <label class="col-sm-2 col-form-label">ภาพสินค้า : </label>
                <div class="col-sm-10">
                    <input type="file" name="ProImg" class="form-control" required>
                </div>
            </div>
            <div class="form-group row">
                <label class="col-sm-2 col-form-label">วันที่เพิ่มสินค้า : </label>
                <div class="col-sm-10">
                    <input type="date" name="ProDate" class="form-control" required>
                </div>
            </div>
            <div class="form-group row">
                <div class="col-sm-2"></div>
                <div class="col-sm-10 text-right">
                    <button type="submit" class="btn btn-primary">เพิ่มข้อมูลสินค้า</button>
                </div>
            </div>
        </form>
        <?php
        echo "<center>";
        echo "<br>";
        echo "<a href = Adminmenu.php>กลับหน้าเมนูหลัก</a>";
        echo "<br>";
        echo "<b>@THE SHOP";
        ?>
    </div>
</body>

</html>