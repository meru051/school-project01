<?php
require('fpdf.php');
require_once '../database_rayhanrp.php';
$semesterRayhanRP = $_GET['semester'];
$tahunAjaranRayhanRP = $_GET['tahun_ajaran'];
$idKelasRayhanRP = $_GET['id_kelas'];

if ($semesterRayhanRP != 'IS NOT NULL') {
        if ($semesterRayhanRP == "1" || $semesterRayhanRP == "2") {
                $semesterRayhanRP = "= '$semesterRayhanRP'";
        }
}

if ($tahunAjaranRayhanRP != 'IS NOT NULL') {
    $tahunAjaranRayhanRP = "= '$tahunAjaranRayhanRP'";
}
        
if ($idKelasRayhanRP != 'IS NOT NULL') {
    $idKelasRayhanRP = "= '$idKelasRayhanRP'";
}

$dataSiswaRayhanRP = mysqli_query($databaseRayhanRP, "SELECT nilai_rayhanrp.*, siswa_rayhanrp.nama, siswa_rayhanrp.tempat_lahir, siswa_rayhanrp.tgl_lahir, siswa_rayhanrp.alamat, kelas_rayhanrp.*, absensi_rayhanrp.id_absen, absensi_rayhanrp.sakit, absensi_rayhanrp.izin, absensi_rayhanrp.alfa, mapel_rayhanrp.nama_mapel FROM nilai_rayhanrp INNER JOIN siswa_rayhanrp ON nilai_rayhanrp.nis = siswa_rayhanrp.nis INNER JOIN kelas_rayhanrp ON siswa_rayhanrp.id_kelas = kelas_rayhanrp.id_kelas INNER JOIN absensi_rayhanrp ON siswa_rayhanrp.nis = absensi_rayhanrp.nis INNER JOIN mapel_rayhanrp ON nilai_rayhanrp.id_mapel = mapel_rayhanrp.id_mapel WHERE nilai_rayhanrp.semester $semesterRayhanRP AND nilai_rayhanrp.tahun_ajaran $tahunAjaranRayhanRP AND siswa_rayhanrp.id_kelas $idKelasRayhanRP");
$dataRayhanRP = mysqli_fetch_array($dataSiswaRayhanRP);
if (!$dataRayhanRP) {
    printf("<script>alert('Data tidak ditemukan');window.location='../siswa_list_rayhanrp.php';</script>");
}

class RaportPDF extends FPDF {
    function Header() {
        $this->SetFont('Arial','B',14);
        $this->Cell(0,6,'DINAS PENDIDIKAN KOTA CIMAHI',0,1,'C');
        $this->SetFont('Arial','B',13);
        $this->Cell(0,5,'SMK NEGERI 2 CIMAHI',0,1,'C');
        $this->SetFont('Arial','',9);
        $this->Cell(0,4,'Jl. Kamarung KM. 1,5 No. 69, Citeureup, Kec. Cimahi Utara, Kota Cimahi, Jawa Barat',0,1,'C');
        $this->Ln(3);
        $this->SetDrawColor(0,0,0);
        $this->SetLineWidth(0.5);
        $this->Line(10, $this->GetY(), 200, $this->GetY());
        $this->Ln(2);
    }
    
    function Footer() {
        $this->SetY(-30);
        $this->SetFont('Arial','',9);
        $this->Cell(0,4,'Page '.$this->PageNo(),0,0,'C');
    }
}

$pdf = new RaportPDF();
$pdf->AddPage();
$noRayhanRP = 0;
    $pdf->SetFont('Arial','B',8);
    $pdf->SetFillColor(220,220,220);
    $pdf->SetDrawColor(0,0,0);
    $pdf->Cell(10,7,'No',1,0,'C',true);
    $pdf->Cell(20,7,'NIS',1,0,'C',true);
    $pdf->Cell(35,7,'Nama',1,0,'C',true);
    $pdf->Cell(30,7,'Mata Pelajaran',1,0,'C',true);
    $pdf->Cell(20,7,'Nilai Akhir',1,0,'C',true);
    $pdf->Cell(35,7,'Keterangan',1,0,'C',true);
    $pdf->Cell(20,7,'Tahun Ajaran',1,0,'C',true);
    $pdf->Cell(20,7,'Semester',1,1,'C',true);

    mysqli_data_seek($dataSiswaRayhanRP, 0);
    while ( $dataRayhanRP = mysqli_fetch_array($dataSiswaRayhanRP)) {
        $noRayhanRP++;
        $pdf->SetFont('Arial','',8 );
        $pdf->Cell(10,7,$noRayhanRP,1,0,'C');
        $pdf->Cell(20,7,$dataRayhanRP['nis'],1,0,'C');
        $pdf->Cell(35,7,$dataRayhanRP['nama'],1,0,'L');
        $pdf->Cell(30,7,$dataRayhanRP['nama_mapel'],1,0,'L');
        $nilaiAkhir = round(($dataRayhanRP['nilai_harian'] + $dataRayhanRP['nilai_uts'] + $dataRayhanRP['nilai_uas']) / 3);
        $pdf->Cell(20,7,$nilaiAkhir,1,0,'C');
        $pdf->Cell(35,7,$dataRayhanRP['keterangan'],1,0,'C');
        $pdf->Cell(20,7,$dataRayhanRP['tahun_ajaran'],1,0,'C');
        $pdf->Cell(20,7,$dataRayhanRP['semester'],1,1,'C');
        }
    
$pdf->Output('I');
?>