<?php
	include 'menu2.php';
	$id = $_GET['id'];
	$curl = curl_init();
	curl_setopt_array($curl, array(
		CURLOPT_URL => 'http://localhost:8080/penjualan/api.php/records/pesanan_detail?filter=id_pesanan,eq,'.$id,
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

<a href="riwayat.php" class="btn btn-secondary float-right">Kembali</a>
<h3>Detail Pesanan</h3><br>

<table class="table table-bordered">
	<thead>
		<tr>
			<th>No.</th>
			<th>Produk</th>
			<th>Jumlah</th>
			<th>Harga (Rp)</th>
		</tr>
	</thead>
	<tbody>
		<?php
			$no = 1;
			$total = 0;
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
				<td class="text-center"><?= $x->jumlah ?></td>
				<td class="text-right">
					<?= $data2->harga ?>
					<?php $total += $data2->harga; ?>
				</td>
			</tr>
		<?php } ?>
	</tbody>
	<tfoot>
		<tr>
			<th colspan="3" class="text-right">Total Harga</th>
			<th class="text-right"><?= $total ?></th>
		</tr>
	</tfoot>
</table>

</div>
</body>
</html>