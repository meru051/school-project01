<?php 
require_once 'database_rayhanrp.php';
$idNilaiRayhanRP = $_GET['id_nilai'];

mysqli_query($databaseRayhanRP,"DELETE FROM nilai_rayhanrp WHERE id_nilai='$idNilaiRayhanRP'");

echo "<script>alert('Data Berhasil Dihapus!'); window.location='nilai_list_rayhanrp.php';</script>";
?>