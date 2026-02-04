<?php
require_once 'database_rayhanrp.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="stylesheet" href="style_rayhanrp.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List Siswa - Admin Web Kursus</title>
</head>
<center>

    <body>
        <?php
        $no = "1";
        if (!isset($_GET['id_kelas'])) {
            $_GET['id_kelas'] = 'IS NOT NULL';
        }
        if (!isset($_GET['tahun_ajaran'])) {
            $_GET['tahun_ajaran'] = 'IS NOT NULL';
        }
        $idKelasDipilihRayhanRP = $_GET['id_kelas'];
        $tahunAjaranDipilihRayhanRP = $_GET['tahun_ajaran'];
        
        if ($idKelasDipilihRayhanRP === 'IS NOT NULL') {
            $idKelasRayhanRP = $idKelasDipilihRayhanRP;
        } else {
            $idKelasRayhanRP = "= '$idKelasDipilihRayhanRP'";
        }
        
        if ($tahunAjaranDipilihRayhanRP === 'IS NOT NULL') {
            $tahunAjaranRayhanRP = $tahunAjaranDipilihRayhanRP;
        } else {
            $tahunAjaranRayhanRP = "= '$tahunAjaranDipilihRayhanRP'";
        }
        
        $dataSiswaRayhanRP = mysqli_query($databaseRayhanRP, "SELECT siswa_rayhanrp.*, kelas_rayhanrp.nama_kelas, nilai_rayhanrp.semester, nilai_rayhanrp.tahun_ajaran FROM siswa_rayhanrp INNER JOIN kelas_rayhanrp ON siswa_rayhanrp.id_kelas = kelas_rayhanrp.id_kelas INNER JOIN nilai_rayhanrp ON siswa_rayhanrp.nis = nilai_rayhanrp.nis WHERE siswa_rayhanrp.id_kelas $idKelasRayhanRP AND nilai_rayhanrp.tahun_ajaran $tahunAjaranRayhanRP GROUP BY siswa_rayhanrp.nis, nilai_rayhanrp.tahun_ajaran ORDER BY siswa_rayhanrp.nis ASC");
        ?>

        <table style="margin-bottom: 50px;">
            <tr>
                <th colspan="9" style="background-color: #a5cfd5; font-size: 24px; color: #00303f; text-align: center;">Tabel Siswa <br>
                    <select style="text-align: center; padding: 8px; width: 170px; border-radius: 6px; background-color: #ffffff;" onchange="location = this.value;">
                        <?php
                        $filterTahunRayhanRP = array();
                        if ($idKelasDipilihRayhanRP !== 'IS NOT NULL') {
                            $filterTahunRayhanRP[] = "id_kelas=" . $idKelasDipilihRayhanRP;
                        }
                        $pilihanSemuaTahunRayhanRP = "siswa_list_rayhanrp.php?tahun_ajaran=IS NOT NULL";
                        if (!empty($filterTahunRayhanRP)) {
                            $pilihanSemuaTahunRayhanRP .= "&" . implode("&", $filterTahunRayhanRP);
                        }
                        ?>
                        <option value="<?php echo $pilihanSemuaTahunRayhanRP; ?>">Semua Tahun Ajaran</option>
                        <?php
                        $tahunAjaranQueryRayhanRP = mysqli_query($databaseRayhanRP, "SELECT DISTINCT tahun_ajaran FROM nilai_rayhanrp ORDER BY tahun_ajaran ASC");
                        while ($dataTahunRayhanRP = mysqli_fetch_array($tahunAjaranQueryRayhanRP)) {
                            $pilihanTahunRayhanRP = "siswa_list_rayhanrp.php?tahun_ajaran=" . $dataTahunRayhanRP['tahun_ajaran'];
                            if ($idKelasDipilihRayhanRP !== 'IS NOT NULL') {
                                $pilihanTahunRayhanRP .= "&id_kelas=" . $idKelasDipilihRayhanRP;
                            }
                            if ($dataTahunRayhanRP['tahun_ajaran'] == $tahunAjaranDipilihRayhanRP) {
                                echo "<option value='" . $pilihanTahunRayhanRP . "' selected>" . $dataTahunRayhanRP['tahun_ajaran'] . "</option>";
                                continue;
                            }
                            echo "<option value='" . $pilihanTahunRayhanRP . "'>" . $dataTahunRayhanRP['tahun_ajaran'] . "</option>";
                        }
                        ?>
                    </select>
                </th>
            </tr>
            <tr>
                <th>NIS</th>
                <th>Nama</th>
                <th>Tempat Lahir</th>
                <th>Tanggal Lahir</th>
                <th>Alamat</th>
                <th>Kelas</th>
                <th>Tahun Ajaran</th>
                <th colspan='2' style='background-color:bisque'>Cetak Raport</th>
            </tr>
            <?php
            if ($dataSiswaRayhanRP->num_rows > 0) {
                while ($dataRayhanRP = mysqli_fetch_array($dataSiswaRayhanRP)) {
                    echo "<tr>";
                    echo "<td>" . $dataRayhanRP["nis"] . "</td>";
                    echo "<td>" . $dataRayhanRP["nama"] . "</td>";
                    echo "<td>" . $dataRayhanRP["tempat_lahir"] . "</td>";
                    echo "<td>" . $dataRayhanRP["tgl_lahir"] . "</td>";
                    echo "<td>" . $dataRayhanRP["alamat"] . "</td>";
                    echo "<td>" . $dataRayhanRP["nama_kelas"] . "</td>";
                    echo "<td>" . $dataRayhanRP["tahun_ajaran"] . "</td>";
                    echo "<td style='text-align:right'><a class='sip' style='text-decoration: none;color: white;padding: 5px 9px;background-color:green;border-radius: 4px;transition: background-color 0.3s ease;' href='laporan_rayhanrp/cetak.php?nis=" . $dataRayhanRP['nis'] . "&semester=1&tahun_ajaran=" . $dataRayhanRP['tahun_ajaran'] . "' onclick=\"return confirm('Cetak Raport?')\">Semester 1</a></td>";
                    echo "<td><a class='sip' style='text-decoration: none;color: white;padding: 5px 9px;background-color:green;border-radius: 4px;transition: background-color 0.3s ease;' href='laporan_rayhanrp/cetak.php?nis=" . $dataRayhanRP['nis'] . "&semester=2&tahun_ajaran=" . $dataRayhanRP['tahun_ajaran'] . "' onclick=\"return confirm('Cetak Raport?')\">Semester 2</a></td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td> Data tidak ditemukan</td></tr>";
            }
            ?>
            <tr>
                <td colspan="14" style="background-color: #a5cfd5; font-size: 18px; color: #00303f; text-align: center;">
                    <b>Total Siswa : <?php echo $dataSiswaRayhanRP->num_rows; ?></b>
                    <label style="font-weight: 600; margin-right: 10px;"></label>
                    <select style="text-align: center; padding: 8px; border: 2px solid #a5cfd5; border-radius: 6px;" onchange="location = this.value;">
                        <?php
                        $filterKelasRayhanRP = array();
                        if ($tahunAjaranDipilihRayhanRP !== 'IS NOT NULL') {
                            $filterKelasRayhanRP[] = "tahun_ajaran=" . $tahunAjaranDipilihRayhanRP;
                        }
                        $pilihanSemuaKelasRayhanRP = "siswa_list_rayhanrp.php?id_kelas=IS NOT NULL";
                        if (!empty($filterKelasRayhanRP)) {
                            $pilihanSemuaKelasRayhanRP .= "&" . implode("&", $filterKelasRayhanRP);
                        }
                        ?>
                        <option value="<?php echo $pilihanSemuaKelasRayhanRP; ?>">Semua Kelas</option>
                        <?php
                        $kelasRayhanRP = mysqli_query($databaseRayhanRP, "SELECT * FROM kelas_rayhanrp ORDER BY nama_kelas ASC");
                        while ($dataKelasRayhanRP = mysqli_fetch_array($kelasRayhanRP)) {
                            $pilihanKelasRayhanRP = "siswa_list_rayhanrp.php?id_kelas=" . $dataKelasRayhanRP['id_kelas'];
                            if ($tahunAjaranDipilihRayhanRP !== 'IS NOT NULL') {
                                $pilihanKelasRayhanRP .= "&tahun_ajaran=" . $tahunAjaranDipilihRayhanRP;
                            }
                            if ($dataKelasRayhanRP['id_kelas'] == $idKelasDipilihRayhanRP) {
                                echo "<option value='" . $pilihanKelasRayhanRP . "' selected>" . $dataKelasRayhanRP['nama_kelas'] . "</option>";
                                continue;
                            }
                            echo "<option value='" . $pilihanKelasRayhanRP . "'>" . $dataKelasRayhanRP['nama_kelas'] . "</option>";
                        }
                        ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td colspan="14" style="background-color: #a5cfd5; font-size: 18px; color: #00303f; text-align: center;">
                    <button class="button" onclick="window.location='nilai_list_rayhanrp.php'"><- Kembali</button>
                </td>
            </tr>
        </table>
    </body>
</center>

</html>