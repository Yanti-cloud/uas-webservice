<?php
	include 'menu2.php';
	$id = $_SESSION['id'];
	$curl = curl_init();
	curl_setopt_array($curl, array(
		CURLOPT_URL => 'http://localhost:8080/penjualan/api.php/records/keranjang?filter=id_pelanggan,eq,'.$id,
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

<h3>Keranjang</h3><br>

<table class="table table-bordered">
	<thead>
		<tr>
			<th>No.</th>
			<th>Nama Produk</th>
			<th>Harga (Rp)</th>
			<th>Jumlah</th>
			<th>Total Harga (Rp)</th>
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
				<td>
					<?php
						$curl2 = curl_init();
						curl_setopt_array($curl2, array(
							CURLOPT_URL => 'http://localhost:8080/penjualan/api.php/records/produk/'.$x->id_produk,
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
				<td class="text-center"><?= $data2->harga ?></td>
				<td class="text-right"><?= $x->jumlah ?></td>
				<td class="text-right"><?= $data2->harga*$x->jumlah ?></td>
				<td class="text-center">
					<a href="keranjang-hapus.php?id=<?= $x->id_keranjang ?>" class="btn btn-sm btn-danger">
						Hapus
					</a>
				</td>
			</tr>
		<?php } ?>
	</tbody>
</table>

<?php if (count($data->records) > 0) { ?>
	<div class="text-center">
		<button type="button" class="btn btn-lg btn-success ubah" data-toggle="modal" data-target="#modalPesan">
			Pesan Sekarang
		</button>
	</div>
<?php } ?>

<div class="modal fade" id="modalPesan">
	<div class="modal-dialog modal-sm">
		<form class="modal-content" method="POST" action="keranjang-pesan.php">
			<div class="modal-header">
				<h4 class="modal-title">Pesan Sekarang</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<input type="hidden" name="id" id="id">
				<div class="form-group">
					<label>Waktu Pengiriman</label>
					<input type="datetime-local" name="pengiriman" class="form-control" required>
				</div>
			</div>
			<div class="modal-footer">
				<button type="submit" class="btn btn-primary">Oke</button>
			</div>
		</form>
	</div>
</div>

</div>
</body>
</html>