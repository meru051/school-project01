<?php
require('fpdf.php');
require_once '../database_rayhanrp.php';
$nis = $_GET['nis'];
$semester = $_GET['semester'];
$dataSiswaRayhanRP = mysqli_query($databaseRayhanRP, "SELECT nilai_rayhanrp.*, siswa_rayhanrp.nama, siswa_rayhanrp.tempat_lahir, siswa_rayhanrp.tgl_lahir, siswa_rayhanrp.alamat, kelas_rayhanrp.*, absensi_rayhanrp.id_absen, absensi_rayhanrp.sakit, absensi_rayhanrp.izin, absensi_rayhanrp.alfa, mapel_rayhanrp.nama_mapel FROM nilai_rayhanrp INNER JOIN siswa_rayhanrp ON nilai_rayhanrp.nis = siswa_rayhanrp.nis INNER JOIN kelas_rayhanrp ON siswa_rayhanrp.id_kelas = kelas_rayhanrp.id_kelas INNER JOIN absensi_rayhanrp ON siswa_rayhanrp.nis = absensi_rayhanrp.nis INNER JOIN mapel_rayhanrp ON nilai_rayhanrp.id_mapel = mapel_rayhanrp.id_mapel WHERE nilai_rayhanrp.nis = '$nis' AND nilai_rayhanrp.semester = '$semester' ORDER BY nilai_rayhanrp.id_nilai ASC");
$dataRayhanRP = mysqli_fetch_array($dataSiswaRayhanRP);
if (!$dataRayhanRP) {
    printf("<script>alert('Data tidak ditemukan');window.location='../siswa_list_rayhanrp.php';</script>");
}
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',18);
$pdf->Cell(0,10,'LAPORAN HASIL BELAJAR SISWA',0,1,'C');
$pdf->SetFont('Arial','',14);
$pdf->Cell(0,8,'SMK NEGERI 2 CIMAHI',0,1,'C');
$pdf->SetFont('Arial','',12);
$pdf->Cell(0,8,'Jl. Kamarung KM. 1,5 No. 69, Citeureup, Kec. Cimahi Utara, Kota Cimahi, Jawa Barat',0,1,'C');
$pdf->SetFont('Arial','',13);
$pdf->Cell(0,8,'Tahun Pelajaran -',0,1,'C');
$pdf->Ln(8);

$pdf->SetFont('Arial','',12);
$pdf->SetFillColor(230, 240, 255);
$pdf->Cell(0,1,'',0,1);
$pdf->Cell(60,8,'NIS',1,0,'L',true);
$pdf->Cell(0,8,'   : '.$dataRayhanRP['nis'],1,1,'L',true);
$pdf->Cell(60,8,'Nama',1,0,'L',true);
$pdf->Cell(0,8,'   : '.$dataRayhanRP['nama'],1,1,'L',true);
$pdf->Cell(60,8,'Tempat, Tanggal Lahir',1,0,'L',true);
$pdf->Cell(0,8,'   : '.$dataRayhanRP['tempat_lahir'].', '.$dataRayhanRP['tgl_lahir'],1,1,'L',true);
$pdf->Cell(60,8,'Alamat',1,0,'L',true);
$pdf->Cell(0,8,'   : '.$dataRayhanRP['alamat'],1,1,'L',true);
$pdf->Cell(60,8,'Kelas',1,0,'L',true);
$pdf->Cell(0,8,'   : '.$dataRayhanRP['nama_kelas'],1,1,'L',true);
$pdf->Cell(60,8,'Semester',1,0,'L',true);
$pdf->Cell(0,8,'   : '.$dataRayhanRP['semester'],1,1,'L',true);
$pdf->Ln(8);

$pdf->SetFont('Arial','B',14);
$pdf->Cell(0,10,'Nilai Akhir Mata Pelajaran',0,1,'C');
if ($dataSiswaRayhanRP -> num_rows > 0) {
    $pdf->SetFont('Arial','B',12);
    $pdf->SetFillColor(200, 220, 255);
    $pdf->Cell(60,10,'Mata Pelajaran',1,0,'C',true);
    $pdf->Cell(40,10,'Nilai Akhir',1,0,'C',true);
    $pdf->Cell(0,10,'Keterangan',1,1,'C',true);
    $pdf->SetFont('Arial','',12);
    foreach ($dataSiswaRayhanRP as $dataRayhanRP) {
        $pdf->Cell(60,10,$dataRayhanRP['nama_mapel'],1,0);
        $pdf->Cell(40,10,$dataRayhanRP['nilai_akhir'],1,0,'C');
        $pdf->Cell(0,10,$dataRayhanRP['keterangan'],1,1,'C');
    }
} else {
    $pdf->Cell(0,10,'Data tidak ditemukan',1,1,'C');
}
$pdf->Ln(8);
$pdf->SetFont('Arial','B',14);
$pdf->Cell(0,10,'Rekapitulasi Absensi',0,1,'C');
$pdf->SetFont('Arial','B',12);
$pdf->SetFillColor(200, 220, 255);
$pdf->Cell(60,10,'Sakit',1,0,'C',true);
$pdf->Cell(60,10,'Izin',1,0,'C',true);
$pdf->Cell(0,10,'Alfa',1,1,'C',true);
$pdf->SetFont('Arial','',12);
$pdf->Cell(60,10,$dataRayhanRP['sakit'],1,0,'C');
$pdf->Cell(60,10,$dataRayhanRP['izin'],1,0,'C');
$pdf->Cell(0,10,$dataRayhanRP['alfa'],1,1,'C');
$pdf->Ln(15);

$pdf->SetFont('Arial','',12);
$pdf->Cell(0,8,'',0,1);
$pdf->Cell(0,8,'Cimahi, '.date('d-m-Y'),0,1,'R');
$pdf->Cell(0,8,'Wali Kelas',0,1,'R');
$pdf->Ln(15);
$pdf->Cell(0,8,'_________________________',0,1,'R');
$pdf->Cell(0,8,'(Nama Wali Kelas)',0,1,'R');
$pdf->Output('D', 'Raport_Siswa_'.$nis.'_Semester_'.$semester.'.pdf');
?>