	<div class="container mt-3">
		<div class="row mx-3 me-3">
			<div class="col-md-8 col-sm-10">
				<h2> Tambah Pelanggan </h2>

				<form method="post" enctype="multipart/form-data">
					<div class="form-group">
						<label> Nama Pelanggan </label>
						<input type="text" class="form-control" name="nama">
					</div>
					<div class="form-group">
						<label> Telepon </label>
						<input type="number" class="form-control" name="telepon">
					</div>
					<div class="form-group">
						<label> Email</label>
						<input type="email" class="form-control" name="email">
					</div>
					<div class="form-group">
						<label> Password </label>
						<input type="password" class="form-control" name="password">
					</div>
					<button class="btn btn-primary mt-3" name="save"> Simpan </button>
				</form>

				<?php
				if (isset($_POST['save']))
				{
					$koneksi->query("INSERT INTO pelanggan(nama_pelanggan,telepon_pelanggan,email_pelanggan,password_pelanggan) VALUES('$_POST[nama]','$_POST[telepon]','$_POST[email]','$_POST[password]')");

					echo "<div class='alert alert-info'>Data Tersimpan</div>";
					echo "<meta http-equiv='refresh' content='1;url=index.php?halaman=pelanggan'>";
				}
				?>
			</div>
		</div>
	</div>