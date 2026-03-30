<?php
// ===== THÊM =====
if(isset($_POST['them'])){
    ob_start();
    include("../TaoAPI/themnhansu.php");
    $kq = ob_get_clean();
    echo $kq;
    header("Refresh:1");
}

// ===== XÓA =====
if(isset($_GET['xoa'])){
    $_GET['id'] = $_GET['xoa'];

    ob_start();
    include("../TaoAPI/xoanhansu.php");
    $kq = ob_get_clean();
    echo $kq;

    header("Refresh:1");
}

// ===== LẤY DATA =====
ob_start();
include("../TaoAPI/xemnhansu.php");
$json = ob_get_clean();
$data = json_decode($json, true);
?>

<h3>Them nhan su</h3>
<form method="POST">
    Ma NS: 
      <input type="text" name="manhansu"><br>
    Ho dem: 
    <input type="text" name="hodem"><br>
    Ten: 
    <input type="text" name="ten"><br>
    Bang cap: 
    <input type="text" name="bangcap"><br>
  <input type="submit" name="them" value="Them">
</form>
<table border="1">
    <tr>
        <th>ID</th>
        <th>Ma NS</th>
        <th>Ho dem</th>
        <th>Ten</th>
        <th>Bang cap</th>
        <th>Thao tac</th>
  </tr>

<?php foreach ($data as $row) { ?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['manhansu']; ?></td>
    <td><?php echo $row['hodem']; ?></td>
    <td><?php echo $row['ten']; ?></td>
    <td><?php echo $row['bangcap']; ?></td>
    <td>
        <a href="?xoa=<?php echo $row['id']; ?>" onclick="return confirm('Xóa không?')">Xoaa</a> |
        <a href="?sua=<?php echo $row['id']; ?>">Sua</a></td>
</tr>
<?php } ?>
</table>
