<?php
	include 'menu.php';
	$curl = curl_init();
	curl_setopt_array($curl, array(
		CURLOPT_URL => 'http://localhost:8080/penjualan/api.php/records/pesanan',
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

<h3>Pesanan</h3><br>

<table class="table table-bordered">
	<thead>
		<tr>
			<th>No.</th>
			<th>Waktu</th>
			<th>Pelanggan</th>
			<th>Waktu Pengiriman</th>
			<th>Status</th>
			<th>Opsi</th>
		</tr>
	</thead>
	<tbody>
		<?php
			$no = 1;
			foreach ($data->records as $x) {
		?>
			<tr>
				<td class="text-center"><?= $no++ ?></td>
				<td><?= $x->waktu ?></td>
				<td>
					<?php
						$curl2 = curl_init();
						curl_setopt_array($curl2, array(
							CURLOPT_URL => 'http://localhost:8080/penjualan/api.php/records/pelanggan/'.$x->id_pelanggan,
							CURLOPT_RETURNTRANSFER => true,
							CURLOPT_ENCODING => '',
							CURLOPT_MAXREDIRS => 10,
							CURLOPT_TIMEOUT => 0,
							CURLOPT_FOLLOWLOCATION => true,
							CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
							CURLOPT_CUSTOMREQUEST => 'GET',
						));
						$response2 = curl_exec($curl2);
						curl_close($curl2);
						$data2 = json_decode($response2);
						echo $data2->nama;
					?>
				</td>
				<td><?= $x->pengiriman ?></td>
				<td><?= $x->status ?></td>
				<td class="text-center">
					<a href="pesanan-detail.php?id=<?= $x->id_pesanan ?>" class="btn btn-sm btn-warning">
						Detail
					</a>
					<button type="button" class="btn btn-sm btn-info ubah" data-toggle="modal" data-target="#modalUbah"
						data-id="<?= $x->id_pesanan ?>"
						data-pengiriman="<?= $x->pengiriman ?>"
						data-status="<?= $x->status ?>"
					>
						Ubah
					</button>
					<a href="pesanan-hapus.php?id=<?= $x->id_pesanan ?>" class="btn btn-sm btn-danger">
						Hapus
					</a>
				</td>
			</tr>
		<?php } ?>
	</tbody>
</table>

<div class="modal fade" id="modalUbah">
	<div class="modal-dialog">
		<form class="modal-content" method="POST" action="pesanan-ubah.php">
			<div class="modal-header">
				<h4 class="modal-title">Ubah Pesanan</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<input type="hidden" name="id" id="id">
				<div class="form-group">
					<label>Waktu Pengiriman</label>
					<input type="datetime-local" name="pengiriman" class="form-control" id="pengiriman" required>
				</div>
				<div class="form-group">
					<label>Status</label>
					<select name="status" class="form-control" id="status" required>
						<option value="Proses">Proses</option>
						<option value="Dikirim">Dikirim</option>
						<option value="Selesai">Selesai</option>
						<option value="Batal">Batal</option>
					</select>
				</div>
			</div>
			<div class="modal-footer">
				<button type="submit" class="btn btn-primary">Simpan</button>
			</div>
		</form>
	</div>
</div>

<script>
	$(document).on('click', '.ubah', function () {
		$('#id').val($(this).data('id'))
		$('#pengiriman').val($(this).data('pengiriman'))
		$('#status').val($(this).data('status'))
	})
</script>

</div>
</body>
</html>