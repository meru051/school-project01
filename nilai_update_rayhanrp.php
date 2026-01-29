<?php
    require_once 'database_rayhanrp.php';
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style_rayhanrp.css">
	<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Edit Nilai Siswa - Admin</title>
</head>

<body>
	<?php
	$idNilaiRayhanRP = $_GET['id_nilai'];
	$dataNilaiRayhanRP = mysqli_query($databaseRayhanRP, "SELECT * FROM nilai_rayhanrp where id_nilai='$idNilaiRayhanRP'");
	while ($dataRayhanRP = mysqli_fetch_array($dataNilaiRayhanRP)) {
	?>
		<center>
			<form method="post">
            <table style="width: 67%;">
				<tr>
                <th colspan="2" style="background-color: #a5cfd5; font-size: 24px; color: #00303f; text-align: center;">Form Edit Nilai Siswa</th>
            </tr>
            <tr>
                <th>ID-Nilai</th>
                <td><input type="text" style='background-color:red' readonly name="id_nilai" value="<?php echo $dataRayhanRP['id_nilai']; ?>" required></td>
            </tr>
            <tr>
                <th>NIS</th>
                <td>
                <select name="nis" required>
                    <?php
                    $siswaRayhanRP = mysqli_query($databaseRayhanRP, "SELECT * FROM siswa_rayhanrp");
                    while ($dataSiswaRayhanRP = mysqli_fetch_array($siswaRayhanRP)) {
                        if ($dataSiswaRayhanRP['nis'] == $dataRayhanRP['nis']) {
                            echo "<option value='" . $dataSiswaRayhanRP['nis'] . "' selected>" . $dataSiswaRayhanRP['nama'] . "</option>";
                        } else {
                            echo "<option value='" . $dataSiswaRayhanRP['nis'] . "'>" . $dataSiswaRayhanRP['nama'] . "</option>";
                        }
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
                        if ($dataMapelRayhanRP['id_mapel'] == $dataRayhanRP['id_mapel']) {
                            echo "<option value='" . $dataMapelRayhanRP['id_mapel'] . "' selected>" . $dataMapelRayhanRP['nama_mapel'] . "</option>";
                        } else {
                        echo "<option value='" . $dataMapelRayhanRP['id_mapel'] . "'>" . $dataMapelRayhanRP['nama_mapel'] . "</option>";
                        }
                    }
                    ?>
                </select>
                </td>
            </tr>
            <tr>
                <th>Nilai Harian</th>
                <td><input type="number" name="nilai_harian" value="<?php echo $dataRayhanRP['nilai_harian']; ?>" required></td>
            </tr>
            <tr>
                <th>Nilai UTS</th>
                <td><input type="number" name="nilai_uts" value="<?php echo $dataRayhanRP['nilai_uts']; ?>" required></td>
            </tr>
            <tr>
                <th>Nilai UAS</th>
                <td><input type="number" name="nilai_uas" value="<?php echo $dataRayhanRP['nilai_uas']; ?>" required></td>
            </tr>
            <tr>
                <th>Keterangan</th>
                <td><input type="text" name="keterangan" value="<?php echo $dataRayhanRP['keterangan']; ?>" required></td>
            </tr>
            <tr>
                <th>Semester</th>
                <td>
                    <?php if ($dataRayhanRP['semester'] == "1") {
                        echo
                        '<select name="semester" required>
                            <option value="1" selected>1</option>
                            <option value="2">2</option>
                        </select>';
                    } else {
                        echo
                        '<select name="semester" required>
                            <option value="1">1</option>
                            <option value="2" selected>2</option>
                        </select>';
                    }
                    ?>
                </td>
            </tr>
            <tr>
                <th>Tahun Ajaran</th>
                <td>
                    <?php
                    if ($dataRayhanRP['tahun_ajaran'] == "2024") {
                        echo
                        '<select name="tahun_ajaran" required>
                            <option value="2024" selected>2024</option>
                            <option value="2025">2025</option>
                            <option value="2026">2026</option>
                        </select>';
                    } else if ($dataRayhanRP['tahun_ajaran'] == "2025") {
                        echo
                        '<select name="tahun_ajaran" required>
                            <option value="2024">2024</option>
                            <option value="2025" selected>2025</option>
                            <option value="2026">2026</option>
                        </select>';
                    } else {
                        echo
                        '<select name="tahun_ajaran" required>
                            <option value="2024">2024</option>
                            <option value="2025">2025</option>
                            <option value="2026" selected>2026</option>
                        </select>';
                    }
                    ?>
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
            </table>
			</form>
		</center>
	<?php
	}

    if (isset($_POST ['simpan'])) {
        $idNilaiRayhanRP = $_POST['id_nilai'];
        $nisRayhanRP = $_POST['nis'];
        $idMapelRayhanRP = $_POST['id_mapel'];
        $nilaiHarianRayhanRP = $_POST['nilai_harian'];
        $nilaiUTSRayhanRP = $_POST['nilai_uts'];
        $nilaiUASRayhanRP = $_POST['nilai_uas'];
        $nilaiAkhirRayhanRP = ($nilaiHarianRayhanRP + $nilaiUTSRayhanRP + $nilaiUASRayhanRP) / 3;
        $keteranganRayhanRP = $_POST['keterangan'];
        $semesterRayhanRP = $_POST['semester'];
        $tahunAjaranRayhanRP = $_POST['tahun_ajaran'];

        mysqli_query($databaseRayhanRP,"UPDATE nilai_rayhanrp SET nis='$nisRayhanRP', id_mapel='$idMapelRayhanRP', nilai_harian='$nilaiHarianRayhanRP', nilai_uts='$nilaiUTSRayhanRP', nilai_uas='$nilaiUASRayhanRP', keterangan='$keteranganRayhanRP', semester='$semesterRayhanRP', tahun_ajaran='$tahunAjaranRayhanRP' WHERE id_nilai='$idNilaiRayhanRP'");
        echo "<script>alert('Data Berhasil Diupdate!'); window.location='nilai_list_rayhanrp.php';</script>";
    }
	?>
</body>

</html>