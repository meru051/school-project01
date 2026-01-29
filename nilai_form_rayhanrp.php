<?php
    require_once 'database_rayhanrp.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="style_rayhanrp.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Input Nilai Siswa - Admin</title>
</head>
<center>
<body>
    <table style="width: 67%;">
        <form action="" method="POST">
            <tr>
                <th colspan="2" style="background-color: #a5cfd5; font-size: 24px; color: #00303f; text-align: center;">Form Input Nilai Siswa</th>
            </tr>
            <tr>
                <th>NIS</th>
                <td>
                <select name="nis" required>
                    <?php
                    $siswaRayhanRP = mysqli_query($databaseRayhanRP, "SELECT * FROM siswa_rayhanrp");
                    while ($dataSiswaRayhanRP = mysqli_fetch_array($siswaRayhanRP)) {
                        echo "<option value='" . $dataSiswaRayhanRP['nis'] . "'>" . $dataSiswaRayhanRP['nama'] . "</option>";
                    }
                    ?>
                </td>
            </tr>
            <tr>
                <th>ID-Mapel</th>
                <td>
                <select name="id_mapel" required>
                    <?php
                    $mapelRayhanRP = mysqli_query($databaseRayhanRP, "SELECT * FROM mapel_rayhanrp");
                    while ($dataMapelRayhanRP = mysqli_fetch_array($mapelRayhanRP)) {
                        echo "<option value='" . $dataMapelRayhanRP['id_mapel'] . "'>" . $dataMapelRayhanRP['nama_mapel'] . "</option>";
                    }
                    ?>
                </select>
                </td>
            </tr>
            <tr>
                <th>Nilai Harian</th>
                <td><input type="number" name="nilai_harian" required></td>
            </tr>
            <tr>
                <th>Nilai UTS</th>
                <td><input type="number" name="nilai_uts" required></td>
            </tr>
            <tr>
                <th>Nilai UAS</th>
                <td><input type="number" name="nilai_uas" required></td>
            </tr>
            <tr>
                <th>Keterangan</th>
                <td><input type="text" name="keterangan" required></td>
            <tr>
                <th>Semester</th>
                <td>
                    <select name="semester" required>
                        <option value="1">1</option>
                        <option value="2">2</option>
                    </select>
                </td>
            </tr>
            <tr>
                <th>Tahun Ajaran</th>
                <td>
                    <select name="tahun_ajaran" required>
                        <option value="2021">2021</option>
                        <option value="2022">2022</option>
                        <option value="2023">2023</option>
                        <option value="2024">2024</option>
                        <option value="2025">2025</option>
                        <option value="2026">2026</option>
                    </select>
                </td>
            </tr>
            <tr>
                <th colspan="2" style="background-color: #a5cfd5; font-size: 18px; color: #00303f; text-align: center;">
                    <button class="button" type="submit" name="simpan">Simpan Data</button>
                </th>
            </tr>
            <tr>
                <th colspan="2" style="background-color: #a5cfd5; font-size: 18px; color: #00303f; text-align: center;">
                    <button class="button" type="button" onclick="window.location='nilai_list_rayhanrp.php'">Kembali</button>
                </th>
            </tr>
        </form>
    <?php

    if (isset($_POST['simpan'])) {
        $nisRayhanRP = $_POST['nis'];
        $idMapelRayhanRP = $_POST['id_mapel'];
        $nilaiHarianRayhanRP = $_POST['nilai_harian'];
        $nilaiUTSRayhanRP = $_POST['nilai_uts'];
        $nilaiUASRayhanRP = $_POST['nilai_uas'];
        $nilaiAkhirRayhanRP = ($nilaiHarianRayhanRP + $nilaiUTSRayhanRP + $nilaiUASRayhanRP) / 3;
        $keteranganRayhanRP = $_POST['keterangan'];
        $semesterRayhanRP = $_POST['semester'];
        $tahunAjaranRayhanRP = $_POST['tahun_ajaran'];
        $cekDataRayhanRP = mysqli_query($databaseRayhanRP, "SELECT id_nilai FROM nilai_rayhanrp ORDER BY id_nilai DESC LIMIT 1");
        $dataRayhanRP = mysqli_fetch_assoc($cekDataRayhanRP);
        if ($dataRayhanRP['id_nilai'] != null) {
            $kodeRayhanRP = (int) substr($dataRayhanRP['id_nilai'], 6, 3);
            $kodeRayhanRP++;
        } else {
            $kodeRayhanRP = 1;
        }
            $idNilaiRayhanRP = "NIL - " . str_pad($kodeRayhanRP, 3, "0", STR_PAD_LEFT);
            mysqli_query($databaseRayhanRP,"INSERT INTO nilai_rayhanrp (id_nilai, nis, id_mapel, nilai_harian, nilai_uts, nilai_uas, nilai_akhir, keterangan, semester, tahun_ajaran) VALUES ('$idNilaiRayhanRP', '$nisRayhanRP', '$idMapelRayhanRP', '$nilaiHarianRayhanRP', '$nilaiUTSRayhanRP', '$nilaiUASRayhanRP', '$nilaiAkhirRayhanRP', '$keteranganRayhanRP', '$semesterRayhanRP', '$tahunAjaranRayhanRP')");
            print "<script>alert('Data Berhasil Disimpan'); window.location='nilai_list_rayhanrp.php';</script>";
    }
    ?>
</body>
</center>
</html>