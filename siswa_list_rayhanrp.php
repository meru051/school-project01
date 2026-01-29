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
        $id_kelas = $_GET['id_kelas'];
        if ($id_kelas === 'IS NOT NULL') {
            $id_kelas = $id_kelas;
        } else {
        $id_kelas = "= '$id_kelas'";
        };
        $dataSiswaRayhanRP = mysqli_query($databaseRayhanRP, "SELECT siswa_rayhanrp.*, kelas_rayhanrp.nama_kelas, nilai_rayhanrp.semester FROM siswa_rayhanrp INNER JOIN kelas_rayhanrp ON siswa_rayhanrp.id_kelas = kelas_rayhanrp.id_kelas INNER JOIN nilai_rayhanrp ON siswa_rayhanrp.nis = nilai_rayhanrp.nis WHERE siswa_rayhanrp.id_kelas $id_kelas GROUP BY siswa_rayhanrp.nis ORDER BY siswa_rayhanrp.nis ASC");
        ?>

        <table style="margin-bottom: 50px;">
            <tr>
                <th colspan="8" style="background-color: #a5cfd5; font-size: 24px; color: #00303f; text-align: center;">Tabel Siswa</th>
            </tr>
            <tr>
                <th>NIS</th>
                <th>Nama</th>
                <th>Tempat Lahir</th>
                <th>Tanggal Lahir</th>
                <th>Alamat</th>
                <th>Kelas</th>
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
                    echo "<td style='text-align:right'><a class='sip' style='text-decoration: none;color: white;padding: 5px 9px;background-color:green;border-radius: 4px;transition: background-color 0.3s ease;' href='laporan_rayhanrp/cetak.php?nis=" . $dataRayhanRP['nis'] . "&semester=1' onclick=\"return confirm('Cetak Raport?')\">Semester 1</a></td>";
                    echo "<td><a class='sip' style='text-decoration: none;color: white;padding: 5px 9px;background-color:green;border-radius: 4px;transition: background-color 0.3s ease;' href='laporan_rayhanrp/cetak.php?nis=" . $dataRayhanRP['nis'] . "&semester=2' onclick=\"return confirm('Cetak Raport?')\">Semester 2</a></td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td> Data tidak ditemukan</td></tr>";
            }
            ?>
            <tr>
                <td colspan="13" style="background-color: #a5cfd5; font-size: 18px; color: #00303f; text-align: center;">
                    <b>Total Siswa : <?php echo $dataSiswaRayhanRP->num_rows; ?><b>
                            <select style="text-align: center;" onchange="location = this.value;">
                                <option value="siswa_list_rayhanrp.php?id_kelas=IS NOT NULL">Semua Kelas</option>
                                <?php
                                $kelasRayhanRP = mysqli_query($databaseRayhanRP, "SELECT * FROM kelas_rayhanrp ORDER BY nama_kelas ASC");
                                while ($dataKelasRayhanRP = mysqli_fetch_array($kelasRayhanRP)) {
                                    if ($dataKelasRayhanRP['id_kelas'] == trim($id_kelas, "= '")) {
                                        echo "<option value='siswa_list_rayhanrp.php?id_kelas=" . $dataKelasRayhanRP['id_kelas'] . "' selected>" . $dataKelasRayhanRP['nama_kelas'] . "</option>";
                                        continue;
                                    }
                                    echo "<option value='siswa_list_rayhanrp.php?id_kelas=" . $dataKelasRayhanRP['id_kelas'] . "'>" . $dataKelasRayhanRP['nama_kelas'] . "</option>";
                                }
                                ?>
                </td>
            </tr>
            <tr>
                <td colspan="13" style="background-color: #a5cfd5; font-size: 18px; color: #00303f; text-align: center;">
                    <button class="button" onclick="window.location='nilai_list_rayhanrp.php'"><- Kembali</button>
                </td>
            </tr>
        </table>
    </body>
</center>

</html>