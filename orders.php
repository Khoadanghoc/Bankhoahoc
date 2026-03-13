<?php
session_start();
include "connect.php";

$user = $_SESSION['user'];

$sql = "SELECT * FROM donhang WHERE user='$user'";
$result = mysqli_query($conn,$sql);

while($row = mysqli_fetch_assoc($result)){

echo "Mã đơn: ".$row['id']."<br>";
echo "Ngày: ".$row['ngay']."<br>";
echo "Tổng tiền: ".$row['tongtien']."<br>";

echo "<hr>";
}
?>