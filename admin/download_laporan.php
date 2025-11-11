<?php
include '../include/koneksi.php';
require_once '../vendor/autoload.php';
$mpdf = new \Mpdf\Mpdf();

$tgl_mulai = $_GET["tglm"];
$tgl_selesai = $_GET["tgls"];
$status = $_GET["status"];

$semuadata = array();
$ambil = $koneksi->query("SELECT * FROM pembelian pm LEFT JOIN pelanggan pl on 
    pm.id_pelanggan=pl.id_pelanggan WHERE status_pembelian='$status' AND tanggal_pembelian BETWEEN '$tgl_mulai' AND '$tgl_selesai'");
while($pecah = $ambil->fetch_assoc())
{
    $semuadata[]=$pecah;
}

$isi = "<style>
    body {
        font-family: Arial, sans-serif;
        text-align: center;
    }

    h5 {
        color: #555;
        margin-bottom: 20px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
    }

    th, td {
        border: 1px solid #ddd;
        padding: 8px;
        font-size: 14px;
    }

    th {
        background-color: #f2f2f2;
    }

    .text-center {
        text-align: center;
    }

    tfoot {
        font-weight: bold;
    }

    img {
        float: left;
        width: 35px;
    }
</style>";

$isi .= '<div style="text-align: center;">';
$isi .= '<img src="../assets/img/shop.png" alt="Logo">';
$isi .= "<h3 class='center' style='margin: 0;'> PETSHOP SIMPATAS </h3>";
$isi .= "<h6 class='center' style='margin-top: 5px;'> Make Your Pets Happy | Melayani Jasa Kebutuhan Hewan Peliharaan | Jalan Simpang Piranha Atas </h6>";
$isi .= "</div>";
$isi .= "<hr>";

$isi .= "<h3>Laporan Pembelian ".$status."</h3>";
$isi .= "<h5>Mulai ".date("d F Y",strtotime($tgl_mulai))." hingga ".date("d F Y",strtotime($tgl_selesai))."</h5>";

$isi .= "<table class='table table-bordered' border='1' style='width: 100%; margin-bottom: 10px;'>";
$isi .= "<thead>";
$isi .= "<tr class='text-center'>
            <th style='width: 5%;'>No.</th>
            <th style='width: 25%;'>Pelanggan</th>
            <th style='width: 20%;'>Tanggal</th>
            <th style='width: 20%;'>Jumlah</th>
            <th style='width: 20%;'>Status</th>
        </tr>";
$isi .= "</thead>";
$isi .= "<tbody>";
$total=0;
foreach ($semuadata as $key => $value):
    $total+=$value['total_pembelian'];
    $nomor = $key+1;
    $isi .= "<tr>";
    $isi .= "<td>" .$nomor. "</td>";
    $isi .= "<td>" .$value["nama_pelanggan"]. "</td>";
    $isi .= "<td>" .date("d F Y",strtotime($value["tanggal_pembelian"])). "</td>";
    $isi .= "<td> Rp ".number_format($value["total_pembelian"])." </td>";
    $isi .= "<td>" .$value["status_pembelian"]. "</td>";
    $isi .= "</tr>";
endforeach;
$isi .= "</tbody>";
$isi .= "<tfoot>";
$isi .= "<tr>";
$isi .= "<th colspan='3' class='text-center'>Total</th>";
$isi .= "<th colspan='2' class='text-center'>Rp ".number_format($total)."</th>";
$isi .= "</tr>";
$isi .= "</tfoot>";
$isi .= "</table>";

$mpdf->WriteHTML($isi);
$mpdf->Output("laporan.pdf","I");
?>
