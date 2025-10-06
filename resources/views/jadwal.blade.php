<?php
session_start(); include 'koneksi.php';
if (!isset($_SESSION['email'])) header("Location: login.php");

if (isset($_POST['atur'])) {
  $id = $_POST['id'];
  $tanggal = $_POST['tanggal'];
  mysqli_query($conn, "UPDATE laporan_sampah SET tanggal_jadwal='$tanggal', status='Terjadwal' WHERE id_laporan='$id'");
}
if (isset($_GET['delete'])) {
  $id = $_GET['delete'];
  mysqli_query($conn, "DELETE FROM laporan_sampah WHERE id_laporan='$id'");
}
?>
<!DOCTYPE html>
<html><head><title>Atur Jadwal</title>
<link rel="stylesheet" href="css/style.css"></head>
<body>
<h2>Data Laporan Masuk</h2>
<table>
  <tr><th>ID</th><th>Email</th><th>Alamat</th><th>Keterangan</th><th>Status</th><th>Atur Jadwal</th><th>Aksi</th></tr>
<?php
$q = mysqli_query($conn, "SELECT * FROM laporan_sampah");
while($r = mysqli_fetch_assoc($q)) {
  echo "<tr>
    <td>{$r['id_laporan']}</td>
    <td>{$r['email']}</td>
    <td>{$r['alamat']}</td>
    <td>{$r['keterangan']}</td>
    <td>{$r['status']}</td>
    <td>
      <form method='post'>
        <input type='hidden' name='id' value='{$r['id_laporan']}'>
        <input type='date' name='tanggal'>
        <button name='atur'>Set</button>
      </form>
    </td>
    <td><a href='?delete={$r['id_laporan']}'>Hapus</a></td>
  </tr>";
}
?>
</table>
</body></html>