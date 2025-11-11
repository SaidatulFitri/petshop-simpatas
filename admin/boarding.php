
    <div class="container mt-3">
        <h2 class="mb-3">Paket Boarding</h2>
        <a href="index.php?halaman=tambahboarding" class="btn btn-outline-primary mb-3"><i class="fas fa-plus me-1"></i> Boarding </a>

        <?php
        $semuadata = array();
        $ambil = $koneksi->query("SELECT * FROM boarding");
        while($tiap = $ambil->fetch_assoc()) {
            $semuadata[] = $tiap;
        }
        ?>
        <div class="table-responsive">
            <table class="table table-bordered mt-3">
                <thead>
                    <tr class="text-center">
                        <th> No </th>
                        <th> Jenis Boarding </th>
                        <th> Harga Boarding </th>
                        <th> Deskripsi Boarding </th>
                        <th> Stok Kandang </th>
                        <th> Aksi </th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($semuadata as $key => $value): ?>
                        <tr>
                            <td><?php echo $key+1 ?></td>
                            <td><?php echo $value["jenis_boarding"] ?></td>
                            <td><?php echo number_format($value["harga_boarding"]) ?></td>
                            <td><?php echo $value["deskripsi"] ?></td>
                            <td><?php echo $value["stok_kandang"] ?></td>
                            <td>
                                <a href="index.php?halaman=ubahboarding&id=<?php echo $value['id_boarding']; ?>" class="btn btn-warning mt-1" data-bs-toggle="tooltip" title="Edit Boarding"><i class="fas fa-edit"></i> </a>
                                <a href="index.php?halaman=hapusboarding&id=<?php echo $value['id_boarding'];?>" class="btn btn-danger mt-1" data-bs-toggle="tooltip" title="Hapus Boarding"><i class="fas fa-trash"></i> </a>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </div>


