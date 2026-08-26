<?php
require('connect.php');
echo $user_value = mysqli_escape_string($conn,$_POST["user_id"]);
echo $pass_value = mysqli_escape_string($conn,$_POST["user_pass"]);
if( strlen(trim($user_value)) > 0 & strlen(trim($pass_value)) > 0 ){
$sql = "SELECT * FROM member WHERE mem_user = '".$user_value."' AND
mem_pass= '".$pass_value."';";
$objQuery = mysqli_query($conn, $sql) or die("Error Query [" . $sql . "]");
if($objResult = mysqli_fetch_assoc($objQuery)){
session_start();
$_SESSION["user_id"] = $objResult["mem_id"]; //id
$_SESSION["user_name"] = $objResult["mem_name"]; //Name
$_SESSION["user_status"] = $objResult["mem_status"]; //admin or user
header("location:index.php"); //redirect ไปหน้า index.php
}
else{
echo "Username หรือ password ไม่ถูกต้อง";
echo "<a href=\"login.php\">login อีกครั้ง </a>";
}
mysqli_free_result($objQuery); //คืนค่าหน่วยความจ า
mysqli_close($conn); // ปิดฐานข้อมูล
} //end if
?>