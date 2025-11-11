

<h2 class="mx-3"> <?php echo "Welcome ".$_SESSION['admin']['nama_lengkap'].""; ?> </h2>
<hr>
<!-- <pre><?php // print_r($_SESSION); ?></pre> -->


<div class="container-fluid pt-1">
    <div class="row justify-content-start">

        <div class="col-md-3 col-sm-6 mx-3">
            <div class="card text-bg-primary mb-3" style="max-width: 15rem;">
                <div class="row">
                    <div class="col">
                        <div class="card-body">
                            <h3 class="card-title">
                                <?php include '../include/koneksi.php';
                                $query_produk = mysqli_query($koneksi, "SELECT * FROM produk");
                                $row_produk = mysqli_num_rows($query_produk);
                                echo "$row_produk";?>
                            </h3>
                            <p class="card-text">Data Product </p>
                        </div>
                    </div>
                    <div class="col pt-1 d-flex justify-content-center">
                        <i class="fas fa-cube text-light ml-3 fa-4x"></i>
                    </div>
                </div>
                <div class="card-header d-flex justify-content-center align-items-center"><a href="index.php?halaman=produk" class="small-box-footer text-light"> More info <i class="fas fa-arrow-circle-right"></i></a></div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 mx-3">
            <div class="card text-bg-success mb-3" style="max-width: 15rem;">
                <div class="row">
                    <div class="col">
                        <div class="card-body">
                            <h3 class="card-title">
                                <?php include '../include/koneksi.php';
                                $query_pembelian = mysqli_query($koneksi, "SELECT * FROM pembelian");
                                $row_pembelian = mysqli_num_rows($query_pembelian);
                                echo "$row_pembelian";?>
                            </h3>
                            <p class="card-text">Data Pembelian </p>
                        </div>
                    </div>
                    <div class="col pt-1 d-flex justify-content-center">
                        <i class="fas fa-shopping-bag ml-3 fa-4x"></i>
                    </div>
                </div>
                <div class="card-header d-flex justify-content-center align-items-center"><a href="index.php?halaman=pembelian" class="small-box-footer text-light"> More info <i class="fas fa-arrow-circle-right"></i></a></div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 mx-3">
            <div class="card text-bg-warning mb-3" style="max-width: 15rem;">
                <div class="row">
                    <div class="col">
                        <div class="card-body">
                            <h3 class="card-title">
                                <?php include '../include/koneksi.php';
                                $query_pelayanan = mysqli_query($koneksi, "SELECT * FROM services");
                                $row_pelayanan = mysqli_num_rows($query_pelayanan);
                                echo "$row_pelayanan";?>                                
                            </h3>
                            <p class="card-text">Data Pelayanan </p>
                        </div>
                    </div>
                    <div class="col pt-1 d-flex justify-content-center">
                        <i class="fas fa-cat text-light ml-3 fa-4x"></i>
                    </div>
                </div>
                <div class="card-header d-flex justify-content-center align-items-center"><a href="index.php?halaman=pelayanan" class="small-box-footer text-light"> More info <i class="fas fa-arrow-circle-right"></i></a></div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 mx-3">
            <div class="card text-bg-danger mb-3" style="max-width: 15rem;">
                <div class="row">
                    <div class="col">
                        <div class="card-body">
                            <h3 class="card-title">
                                <?php include '../include/koneksi.php';
                                $query_pelanggan = mysqli_query($koneksi, "SELECT * FROM pelanggan");
                                $row_pelanggan = mysqli_num_rows($query_pelanggan);
                                echo "$row_pelanggan";?>
                            </h3>
                            <p class="card-text">Data Pelanggan </p>
                        </div>
                    </div>
                    <div class="col pt-1 d-flex justify-content-center">
                        <i class="fas fa-user-friends text-light ml-3 fa-4x"></i>
                    </div>
                </div>
                <div class="card-header d-flex justify-content-center align-items-center"><a href="index.php?halaman=pelanggan" class="small-box-footer text-light"> More info <i class="fas fa-arrow-circle-right"></i></a></div>
            </div>
        </div>

<div class="col-md-3 col-sm-6 mx-3">
            <div class="card text-bg-info mb-3" style="max-width: 15rem;">
                <div class="row">
                    <div class="col">
                        <div class="card-body">
                            <h3 class="card-title">
                                <?php include '../include/koneksi.php';
                                $query_pengembalian = mysqli_query($koneksi, "SELECT * FROM pengembalian");
                                $row_pengembalian = mysqli_num_rows($query_pengembalian);
                                echo "$row_pengembalian";?>
                            </h3>
                            <p class="card-text">Data Pengembalian</p>
                        </div>
                    </div>
                    <div class="col pt-1 d-flex justify-content-center">
                        <i class="fas fa-paw text-light ml-3 fa-4x"></i>
                    </div>
                </div>
                <div class="card-header d-flex justify-content-center align-items-center"><a href="index.php?halaman=pengembalian" class="small-box-footer text-light"> More info <i class="fas fa-arrow-circle-right"></i></a></div>
            </div>
        </div>

    </div>
</div>

