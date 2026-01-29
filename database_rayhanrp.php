<?php
$databaseRayhanRP = mysqli_connect("localhost", "root", "","rapot_rayhanrp");

if (mysqli_connect_errno()) {
    echo "koneksi database gagal : " . mysqli_connect_errno();
}
?>