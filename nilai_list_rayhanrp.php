<?php
    require_once 'database_rayhanrp.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="style_rayhanrp.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List Nilai Siswa - Admin Web Kursus</title>
</head>
<center>
    <body>
        <?php
        $no = "1";
        $semester = "";
        if (isset($_GET['semester'])) {
            $semesterValue = $_GET['semester'];
            if ($semesterValue == "1" || $semesterValue == "2") {
                $semester = "= '$semesterValue'";
            }
        } else {
            $semester = "IS NOT NULL";
        }
        if (isset($_GET['tahun_ajaran'])) {
            $tahunAjaran = $_GET['tahun_ajaran'];
            $semester .= " AND tahun_ajaran = '$tahunAjaran'";
        }
        $dataSiswaRayhanRP = mysqli_query($databaseRayhanRP, "SELECT nilai_rayhanrp.*, siswa_rayhanrp.nama, mapel_rayhanrp.nama_mapel FROM nilai_rayhanrp INNER JOIN siswa_rayhanrp ON nilai_rayhanrp.nis = siswa_rayhanrp.nis INNER JOIN mapel_rayhanrp ON nilai_rayhanrp.id_mapel = mapel_rayhanrp.id_mapel WHERE nilai_rayhanrp.semester $semester ORDER BY id_nilai ASC");
        ?>
        <table style="margin-bottom: 50px;">
            <tr>
                <th colspan="13" style="background-color: #a5cfd5; font-size: 24px; color: #00303f; text-align: center;">Tabel Nilai
                    <select onchange="location = this.value;">
                        <option value="nilai_list_rayhanrp.php?semester=IS NOT NULL">Semua Nilai</option>
                        <option value="nilai_list_rayhanrp.php?semester=1">Semester 1</option>
                        <option value="nilai_list_rayhanrp.php?semester=2">Semester 2</option>
                    </select>
                    <select onchange="location = this.value;">
                        <option>Filter Tahun Ajaran</option>
                        <?php
                        $tahunAjaranRayhanRP = mysqli_query($databaseRayhanRP, "SELECT DISTINCT tahun_ajaran FROM nilai_rayhanrp ORDER BY tahun_ajaran ASC");
                        while ($dataTahunAjaranRayhanRP = mysqli_fetch_array($tahunAjaranRayhanRP)) {
                            echo "<option value='nilai_list_rayhanrp.php?semester=$semester&tahun_ajaran=" . $dataTahunAjaranRayhanRP['tahun_ajaran'] . "'>" . $dataTahunAjaranRayhanRP['tahun_ajaran'] . "</option>";
                        }
                        ?>
                    </select>
                </th>
            </tr>
            <tr>
                <th>ID-Nilai</th>
                <th>NIS</th>
                <th>Nama</th>
                <th>Mapel</th>
                <th>Nilai Harian</th>
                <th>Nilai UTS</th>
                <th>Nilai UAS</th>
                <th>Nilai Akhir</th>
                <th>Keterangan</th>
                <th>Semester</th>
                <th>Tahun Ajaran</th>
                <th colspan='2' style='background-color:bisque'>Aksi</th>
            </tr>
            <?php
            if ($dataSiswaRayhanRP -> num_rows > 0) {
                while ($dataRayhanRP = mysqli_fetch_array($dataSiswaRayhanRP)) {
                    echo "<tr>";
                    echo "<td>" . $dataRayhanRP['id_nilai']. "</td>";
                    echo "<td>" . $dataRayhanRP["nis"] . "</td>";
                    echo "<td>" . $dataRayhanRP["nama"] . "</td>";
                    echo "<td>" . $dataRayhanRP["nama_mapel"] . "</td>";
                    echo "<td>" . $dataRayhanRP["nilai_harian"] . "</td>";
                    echo "<td>" . $dataRayhanRP["nilai_uts"] . "</td>";
                    echo "<td>" . $dataRayhanRP["nilai_uas"] . "</td>";
                    echo "<td>" . $dataRayhanRP["nilai_akhir"] . "</td>";
                    echo "<td>" . $dataRayhanRP["keterangan"] . "</td>";
                    echo "<td>" . $dataRayhanRP["semester"] . "</td>";
                    echo "<td>" . $dataRayhanRP["tahun_ajaran"] . "</td>";
                    echo "<td style='text-align:right;'><a class='sip' style='text-decoration: none;color: white;padding: 5px 9px;background-color: BLUE;border-radius: 4px;transition: background-color 0.3s ease;' href='nilai_update_rayhanrp.php?id_nilai=" . $dataRayhanRP['id_nilai'] . "'>Edit</a></td>";
                    echo "<td><a class='sip' style='text-decoration: none;color: white;padding: 5px 9px;background-color: RED;border-radius: 4px;transition: background-color 0.3s ease;' href='nilai_delete_rayhanrp.php?id_nilai=" . $dataRayhanRP['id_nilai'] . "' onclick=\"return confirm('Apakah Anda yakin ingin menghapus data ini?')\">Hapus</a></td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td> Data tidak ditemukan</td></tr>";
            }
            ?>
            <tr>
                <td colspan="13" style="background-color: #a5cfd5; font-size: 18px; color: #00303f; text-align: center;">
                    <button class="button" onclick="window.location='nilai_form_rayhanrp.php'">+ Tambah Data Nilai</button>
                </td>
            </tr>
            <tr>
                <td colspan="13" style="background-color: #a5cfd5; font-size: 18px; color: #00303f; text-align: center;">
                    <button class="button" onclick="window.location='siswa_list_rayhanrp.php'">Tabel Siswa (Cetak Raport)</button>
                </td>
            <tr>
        </table>
    </body>
</center>
</html>