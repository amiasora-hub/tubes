<?php
session_start(); include 'koneksi.php';
if (!isset($_SESSION['email'])) header("Location: login.php");

if (isset($_POST['lapor'])) {
  $alamat = $_POST['alamat'];
  $ket = $_POST['keterangan'];
  $email = $_SESSION['email'];
  mysqli_query($conn, "INSERT INTO laporan_sampah (email, alamat, keterangan, status) VALUES ('$email','$alamat','$ket','Menunggu')");
}
if (isset($_GET['delete'])) {
  $id = $_GET['delete'];
  mysqli_query($conn, "DELETE FROM laporan_sampah WHERE id_laporan='$id'");
}
?>
<!DOCTYPE html>
<html><head><title>Lapor Sampah</title>
<link rel="stylesheet" href="css/style.css"></head>
<body>
  <h2>Lapor Sampah</h2>
  <form method="post" class="form-box">
    <input type="text" name="alamat" placeholder="Alamat">
    <textarea name="keterangan" placeholder="Keterangan"></textarea>
    <button name="lapor">Kirim</button>
  </form>

  <h3>Riwayat Laporan</h3>
  <table>
    <tr><th>ID</th><th>Email</th><th>Alamat</th><th>Keterangan</th><th>Status</th><th>Aksi</th></tr>
    <?php
    $q = mysqli_query($conn, "SELECT * FROM laporan_sampah WHERE email='".$_SESSION['email']."'");
    while($r = mysqli_fetch_assoc($q)) {
      echo "<tr>
        <td>{$r['id_laporan']}</td>
        <td>{$r['email']}</td>
        <td>{$r['alamat']}</td>
        <td>{$r['keterangan']}</td>
        <td>{$r['status']}</td>
        <td><a href='?delete={$r['id_laporan']}'>Hapus</a></td>
      </tr>";
    }
    ?>
  </table>
</body></html>