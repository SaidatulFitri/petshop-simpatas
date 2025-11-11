<?php
include('../include/koneksi.php');
if(isset($_POST['view'])){
if($_POST["view"] != '')
{
   $update_query = "UPDATE comments SET comment_status = 1 WHERE comment_status=0";
   mysqli_query($koneksi, $update_query);
}
// Menggabungkan data dari berbagai tabel dengan UNION ALL
$query = "(
    (SELECT 'pembayaran' AS source, id_pembayaran AS id, tanggal AS date, 'Pembayaran' AS type FROM pembayaran WHERE status = 'unseen')
    UNION ALL
    (SELECT 'pembayaran_boarding' AS source, id_pembayaran AS id, tanggal AS date, 'Pembayaran Boarding' AS type FROM pembayaran_boarding WHERE status = 'unseen')
    UNION ALL
    (SELECT 'pembelian' AS source, id_pembelian AS id, tanggal AS date, 'Pembelian' AS type FROM pembelian WHERE status = 'unseen')
    UNION ALL
    (SELECT 'pelayanan' AS source, id_pelayanan AS id, tanggal AS date, 'Pelayanan' AS type FROM pelayanan WHERE status = 'unseen')
)";
$result = mysqli_query($koneksi, $query);
$output = '';
if(mysqli_num_rows($result) > 0)
{
while($row = mysqli_fetch_array($result))
{
  $output .= '
  <li>
  <a href="#">
   <strong>'.$row["type"].'</strong><br />
  <small><em>'.$row["date"].'</em></small>
  </a>
  </li>
  ';
}
}
else{
    $output .= '<li><a href="#" class="text-bold text-italic">Tidak Ada Notifikasi</a></li>';
}
$status_query = "SELECT * FROM comments WHERE comment_status=0";
$result_query = mysqli_query($koneksi, $status_query);
$count = mysqli_num_rows($result_query);
$data = array(
   'notification' => $output,
   'unseen_notification'  => $count
);
echo json_encode($data);
}
?>