<?php
	include 'menu2.php';
	$id = $_SESSION['id'];
	$curl = curl_init();
	curl_setopt_array($curl, array(
		CURLOPT_URL => 'http://localhost:8080/penjualan/api.php/records/pesanan?filter=id_pelanggan,eq,'.$id,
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

<h3>Riwayat Pesanan</h3><br>

<table class="table table-bordered">
	<thead>
		<tr>
			<th>No.</th>
			<th>Waktu Pesan</th>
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
				<td><?= $x->pengiriman ?></td>
				<td><?= $x->status ?></td>
				<td class="text-center">
					<a href="riwayat-detail.php?id=<?= $x->id_pesanan ?>" class="btn btn-sm btn-warning">
						Detail
					</a>
				</td>
			</tr>
		<?php } ?>
	</tbody>
</table>

</div>
</body>
</html>