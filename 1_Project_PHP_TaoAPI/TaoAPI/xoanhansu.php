<?php
include("ketnoi.php");

$id = $_GET['id'];

$sql = "DELETE FROM nhansu WHERE id=$id";

if(mysqli_query($conn, $sql)){
    echo "xoa thanh cong";
}else{
    echo "loi";
}
?>