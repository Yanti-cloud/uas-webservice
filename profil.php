<?php
	include 'menu2.php';
	$id = $_SESSION['id'];
	$curl = curl_init();
	curl_setopt_array($curl, array(
		CURLOPT_URL => 'http://localhost:8080/penjualan/api.php/records/pelanggan/'.$id,
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_ENCODING => '',
		CURLOPT_MAXREDIRS => 10,
		CURLOPT_TIMEOUT => 0,
		CURLOPT_FOLLOWLOCATION => true,
		CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		CURLOPT_CUSTOMREQUEST => 'GET',
	));
	$response = curl_exec($curl);
	curl_close($curl);
	$data = json_decode($response);
?>

<button type="button" class="btn btn-success float-right" data-toggle="modal" data-target="#modalUbah">Ubah</button>
<h3>Profil</h3><br>

<span style="font-weight: 600;">Nama :</span><p><?= $data->nama ?></p>
<span style="font-weight: 600;">Alamat :</span><p><?= $data->alamat ?></p>
<span style="font-weight: 600;">Nomor Hp :</span><p><?= $data->no_hp ?></p>
<span style="font-weight: 600;">Username :</span><p><?= $data->username ?></p>

<div class="modal fade" id="modalUbah">
	<div class="modal-dialog">
		<form class="modal-content" method="POST" action="profil-ubah.php">
			<div class="modal-header">
				<h4 class="modal-title">Ubah Profil</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<input type="hidden" name="id" value="<?= $data->id_pelanggan ?>">
				<div class="form-group">
					<label>Nama</label>
					<input type="text" name="nama" class="form-control" value="<?= $data->nama ?>" required>
				</div>
				<div class="form-group">
					<label>Alamat</label>
					<input type="text" name="alamat" class="form-control" value="<?= $data->alamat ?>" required>
				</div>
				<div class="form-group">
					<label>Nomor Hp</label>
					<input type="text" name="no_hp" class="form-control" value="<?= $data->no_hp ?>" required>
				</div>
				<div class="form-group">
					<label>Username</label>
					<input type="text" name="username" class="form-control" value="<?= $data->username ?>" required>
				</div>
				<div class="form-group">
					<label>Password <em>(Abaikan jika tidak diubah)</em></label>
					<input type="text" name="password" class="form-control">
				</div>
			</div>
			<div class="modal-footer">
				<button type="submit" class="btn btn-primary">Simpan</button>
			</div>
		</form>
	</div>
</div>

</div>
</body>
</html>