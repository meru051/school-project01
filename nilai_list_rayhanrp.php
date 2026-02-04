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
        $noRayhanRP = "1";
        $semesterRayhanRP = "";
        if (isset($_GET['semester'])) {
            $semesterDipilihRayhanRP = $_GET['semester'];
            if ($semesterDipilihRayhanRP == "1" || $semesterDipilihRayhanRP == "2") {
                $semesterRayhanRP = "= '$semesterDipilihRayhanRP'";
            }
        } else {
            $semesterRayhanRP = "IS NOT NULL";
        }
        
        if (isset($_GET['tahun_ajaran'])) {
            $tahunAjaranDipilihRayhanRP = $_GET['tahun_ajaran'];
            $tahunAjaranRayhanRP = "= '$tahunAjaranDipilihRayhanRP'";
        } else {
            $tahunAjaranRayhanRP = "IS NOT NULL";
        }
        
        if (isset($_GET['id_kelas'])) {
            $idKelasDipilihRayhanRP = $_GET['id_kelas'];
            $idKelasRayhanRP = "= '$idKelasDipilihRayhanRP'";
        } else {
            $idKelasRayhanRP = "IS NOT NULL";
        }

        $dataSiswaRayhanRP = mysqli_query($databaseRayhanRP, "SELECT nilai_rayhanrp.*, siswa_rayhanrp.nama, kelas_rayhanrp.nama_kelas, mapel_rayhanrp.nama_mapel FROM nilai_rayhanrp INNER JOIN siswa_rayhanrp ON nilai_rayhanrp.nis = siswa_rayhanrp.nis INNER JOIN kelas_rayhanrp ON siswa_rayhanrp.id_kelas = kelas_rayhanrp.id_kelas INNER JOIN mapel_rayhanrp ON nilai_rayhanrp.id_mapel = mapel_rayhanrp.id_mapel WHERE nilai_rayhanrp.semester $semesterRayhanRP AND nilai_rayhanrp.tahun_ajaran $tahunAjaranRayhanRP AND siswa_rayhanrp.id_kelas $idKelasRayhanRP ORDER BY id_nilai ASC");
        ?>
        <div class="filter-container-rayhanrp">
            <h3 class="filter-title-rayhanrp">Filter Data Nilai</h3>
            <div class="filter-controls-rayhanrp">
                <div class="filter-group-rayhanrp">
                    <label class="filter-label-rayhanrp">Semester:</label>
                    <select class="filter-select-rayhanrp" onchange="location = this.value;">
                        <?php
                        $pilihanSemuaSemesterRayhanRP = "nilai_list_rayhanrp.php";
                        $filterSemesterRayhanRP = array();
                        if (isset($tahunAjaranDipilihRayhanRP)) {
                            $filterSemesterRayhanRP[] = "tahun_ajaran=" . $tahunAjaranDipilihRayhanRP;
                        }
                        if (isset($idKelasDipilihRayhanRP)) {
                            $filterSemesterRayhanRP[] = "id_kelas=" . $idKelasDipilihRayhanRP;
                        }
                        if (!empty($filterSemesterRayhanRP)) {
                            $pilihanSemuaSemesterRayhanRP .= "?" . implode("&", $filterSemesterRayhanRP);
                        }
                        ?>
                        <option value="<?php echo $pilihanSemuaSemesterRayhanRP; ?>">Semua Semester</option>
                        <?php
                        for ($jumlahSemesterRayhanRP = 1; $jumlahSemesterRayhanRP <= 2; $jumlahSemesterRayhanRP++) {
                            $pilihanSemesterRayhanRP = "nilai_list_rayhanrp.php?semester=" . $jumlahSemesterRayhanRP;
                            if (isset($tahunAjaranDipilihRayhanRP)) {
                                $pilihanSemesterRayhanRP .= "&tahun_ajaran=" . $tahunAjaranDipilihRayhanRP;
                            }
                            if (isset($idKelasDipilihRayhanRP)) {
                                $pilihanSemesterRayhanRP .= "&id_kelas=" . $idKelasDipilihRayhanRP;
                            }
                            if (isset($semesterDipilihRayhanRP) && $jumlahSemesterRayhanRP == $semesterDipilihRayhanRP) {
                                echo "<option value='" . $pilihanSemesterRayhanRP . "' selected>Semester " . $jumlahSemesterRayhanRP . "</option>";
                                continue;
                            }
                            echo "<option value='" . $pilihanSemesterRayhanRP . "'>Semester " . $jumlahSemesterRayhanRP . "</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="filter-group-rayhanrp">
                    <label class="filter-label-rayhanrp">Tahun Ajaran:</label>
                    <select class="filter-select-rayhanrp" onchange="location = this.value;">
                        <?php
                        $pilihanSemuaTahunRayhanRP = "nilai_list_rayhanrp.php";
                        $filterTahunRayhanRP = array();
                        if (isset($semesterDipilihRayhanRP)) {
                            $filterTahunRayhanRP[] = "semester=" . $semesterDipilihRayhanRP;
                        }
                        if (isset($idKelasDipilihRayhanRP)) {
                            $filterTahunRayhanRP[] = "id_kelas=" . $idKelasDipilihRayhanRP;
                        }
                        if (!empty($filterTahunRayhanRP)) {
                            $pilihanSemuaTahunRayhanRP .= "?" . implode("&", $filterTahunRayhanRP);
                        }
                        ?>
                        <option value="<?php echo $pilihanSemuaTahunRayhanRP; ?>">Semua Tahun Ajaran</option>
                        <?php
                        $tahunAjaranRayhanRP = mysqli_query($databaseRayhanRP, "SELECT DISTINCT tahun_ajaran FROM nilai_rayhanrp ORDER BY tahun_ajaran ASC");
                        while ($dataTahunAjaranRayhanRP = mysqli_fetch_array($tahunAjaranRayhanRP)) {
                            $pilihanTahunRayhanRP = "nilai_list_rayhanrp.php?tahun_ajaran=" . $dataTahunAjaranRayhanRP['tahun_ajaran'];
                            if (isset($semesterDipilihRayhanRP)) {
                                $pilihanTahunRayhanRP .= "&semester=" . $semesterDipilihRayhanRP;
                            }
                            if (isset($idKelasDipilihRayhanRP)) {
                                $pilihanTahunRayhanRP .= "&id_kelas=" . $idKelasDipilihRayhanRP;
                            }
                            if (isset($tahunAjaranDipilihRayhanRP) && $dataTahunAjaranRayhanRP['tahun_ajaran'] == $tahunAjaranDipilihRayhanRP) {
                                echo "<option value='" . $pilihanTahunRayhanRP . "' selected>" . $dataTahunAjaranRayhanRP['tahun_ajaran'] . "</option>";
                                continue;
                            }
                            echo "<option value='" . $pilihanTahunRayhanRP . "'>" . $dataTahunAjaranRayhanRP['tahun_ajaran'] . "</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="filter-group-rayhanrp">
                    <label class="filter-label-rayhanrp">Kelas:</label>
                    <select class="filter-select-rayhanrp" onchange="location = this.value;">
                        <?php
                        $pilihanSemuaKelasRayhanRP = "nilai_list_rayhanrp.php";
                        $filterKelasRayhanRP = array();
                        if (isset($semesterDipilihRayhanRP)) {
                            $filterKelasRayhanRP[] = "semester=" . $semesterDipilihRayhanRP;
                        }
                        if (isset($tahunAjaranDipilihRayhanRP)) {
                            $filterKelasRayhanRP[] = "tahun_ajaran=" . $tahunAjaranDipilihRayhanRP;
                        }
                        if (!empty($filterKelasRayhanRP)) {
                            $pilihanSemuaKelasRayhanRP .= "?" . implode("&", $filterKelasRayhanRP);
                        }
                        ?>
                        <option value="<?php echo $pilihanSemuaKelasRayhanRP; ?>">Semua Kelas</option>
                        <?php
                        $kelasRayhanRP = mysqli_query($databaseRayhanRP, "SELECT * FROM kelas_rayhanrp ORDER BY nama_kelas ASC");
                        while ($dataKelasRayhanRP = mysqli_fetch_array($kelasRayhanRP)) {
                            $pilihanKelasRayhanRP = "nilai_list_rayhanrp.php?id_kelas=" . $dataKelasRayhanRP['id_kelas'];
                            if (isset($semesterDipilihRayhanRP)) {
                                $pilihanKelasRayhanRP .= "&semester=" . $semesterDipilihRayhanRP;
                            }
                            if (isset($tahunAjaranDipilihRayhanRP)) {
                                $pilihanKelasRayhanRP .= "&tahun_ajaran=" . $tahunAjaranDipilihRayhanRP;
                            }
                            if (isset($idKelasDipilihRayhanRP) && $dataKelasRayhanRP['id_kelas'] == $idKelasDipilihRayhanRP) {
                                echo "<option value='" . $pilihanKelasRayhanRP . "' selected>" . $dataKelasRayhanRP['nama_kelas'] . "</option>";
                                continue;
                            }
                            echo "<option value='" . $pilihanKelasRayhanRP . "'>" . $dataKelasRayhanRP['nama_kelas'] . "</option>";
                        }
                        ?>
                    </select>
                </div>
            </div>
        </div>
        <a href="laporan_rayhanrp/cetakAll.php?semester=<?php echo isset($semesterDipilihRayhanRP) ? $semesterDipilihRayhanRP : 'IS NOT NULL'; ?>&tahun_ajaran=<?php echo isset($tahunAjaranDipilihRayhanRP) ? $tahunAjaranDipilihRayhanRP : 'IS NOT NULL'; ?>&id_kelas=<?php echo isset($idKelasDipilihRayhanRP) ? $idKelasDipilihRayhanRP : 'IS NOT NULL'; ?>" class="button" style="margin-top: 20px; margin-bottom: 20px; text-decoration: none; color: white; padding: 10px 28.4%; background-color: #4CAF50; border-radius: 6px; transition: background-color 0.3s ease;">Cetak Semua Nilai (PDF)</a>
        <table style="margin-bottom: 50px;">
            <tr>
                <th colspan="14" style="background-color: #a5cfd5; font-size: 24px; color: #00303f; text-align: center;">Tabel Nilai
            <tr>
                <th>ID-Nilai</th>
                <th>NIS</th>
                <th>Nama</th>
                <th>Kelas</th>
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
                    echo "<td>" . $dataRayhanRP["nama_kelas"] . "</td>";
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
                <td colspan="14" style="background-color: #a5cfd5; font-size: 18px; color: #00303f; text-align: center;">
                    <button class="button" onclick="window.location='nilai_form_rayhanrp.php'">+ Tambah Data Nilai</button>
                </td>
            </tr>
            <tr>
                <td colspan="14" style="background-color: #a5cfd5; font-size: 18px; color: #00303f; text-align: center;">
                    <button class="button" onclick="window.location='siswa_list_rayhanrp.php'">Tabel Siswa (Cetak Raport)</button>
                </td>
            <tr>
        </table>
    </body>
</center>
</html>