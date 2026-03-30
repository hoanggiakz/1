<?php
include("ketnoi.php");

$manhansu = $_POST['manhansu'];
$hodem = $_POST['hodem'];
$ten = $_POST['ten'];
$bangcap = $_POST['bangcap'];

$sql = "INSERT INTO nhansu(manhansu,hodem,ten,bangcap)
        VALUES('$manhansu','$hodem','$ten','$bangcap')";

if(mysqli_query($conn, $sql)){
    echo "them thanh cong";
}else{
    echo "loi";
}
?>