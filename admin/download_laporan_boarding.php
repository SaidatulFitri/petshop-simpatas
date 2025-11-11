<?php
include '../include/koneksi.php';
require_once '../vendor/autoload.php';
$mpdf = new \Mpdf\Mpdf();

// Ambil parameter dari URL
$tgl_pesan = $_GET["tglm"];
$tgl_selesai = $_GET["tgls"];
$status = $_GET["status"];

$semuadata = array();
$ambil = $koneksi->query("SELECT * FROM services pm LEFT JOIN pelanggan pl on 
    pm.id_pelanggan=pl.id_pelanggan WHERE status_boarding='$status' AND tgl_pesan BETWEEN '$tgl_pesan' AND '$tgl_selesai'");

while ($pecah = $ambil->fetch_assoc()) {
    $semuadata[] = $pecah;
}

// Output query result for debugging
// Cek apakah array kosong
if (empty($semuadata)) {
    echo "<p> Tidak ada data yang ditemukan. </p>";
} else {

    $isi = "<style>
        @media print {
            body {
                font-family: Arial, sans-serif;
                text-align: center;
            }

            table {
                width: 100%;
                border-collapse: collapse;
            }

            th,
            td {
                border: 1px solid #ddd;
                padding: 8px;
                font-size: 14px;
                text-align: center;
            }

            th {
                background-color: #f2f2f2;
            }

            .header {
                text-align: right;
                border-bottom: 1px solid #ddd;
                font-size: 14px;
            }

            img {
                float: left;
                width: 35px;
            }
        }
    </style>";

$isi .= '<div style="text-align: center;">';
$isi .= '<img src="../assets/img/shop.png" alt="Logo">';
$isi .= "<h3 class='center' style='margin: 0;'> PETSHOP SIMPATAS </h3>";
$isi .= "<h6 class='center' style='margin-top: 5px;'> Make Your Pets Happy | Melayani Jasa Kebutuhan Hewan Peliharaan | Jalan Simpang Piranha Atas </h6>";
$isi .= "</div>";
$isi .= "<hr>";

    $isi .= "<h3> Laporan Status " . $status . "</h3>";
    $isi .= "<h5> Tanggal " . date("d F Y", strtotime($tgl_pesan)) . " hingga " . date("d F Y", strtotime($tgl_selesai)) . "</h5>";
    $isi .= "<table class='table table-bordered' border='1'>";
    $isi .= "<thead>";
    $isi .= "<tr class='text-center'>
    <th> No. </th>
    <th> Pelanggan </th>
    <th> Tgl Pesan </th>
    <th> Tgl Selesai </th>
    <th> Jumlah </th>
    <th> Status </th>
    </tr>";
    $isi .= "</thead>";
    $isi .= "<tbody>";
    $total = 0;
    foreach ($semuadata as $key => $value) :
        $total += $value['subtotal'];
        $nomor = $key + 1;
        $isi .= "<tr>";
        $isi .= "<td>" . $nomor . "</td>";
        $isi .= "<td>" . $value["nama"] . "</td>";
        $isi .= "<td>" . date("d F Y", strtotime($value["tgl_pesan"])) . "</td>";
        $isi .= "<td>" . date("d F Y", strtotime($value["tgl_selesai"])) . "</td>";
        $isi .= "<td> Rp " . number_format($value["subtotal"]) . " </td>";
        $isi .= "<td>" . $value["status_boarding"] . "</td>";
        $isi .= "</tr>";
    endforeach;
    $isi .= "</tbody>";
    $isi .= "<tfoot>";
    $isi .= "<tr>";
    $isi .= "<th colspan='3' class='text-center'> Total </th>";
    $isi .= "<th colspan='2' class='text-center'> Rp " . number_format($total) . " </th>";
    $isi .= "<th></th>";
    $isi .= "</tr>";
    $isi .= "</tfoot>";
    $isi .= "</table>";

    // Write some HTML code:
    $mpdf->WriteHTML($isi);

    // Output a PDF file directly to the browser
    $mpdf->Output("laporan_boarding.pdf", "I");
}
?>
