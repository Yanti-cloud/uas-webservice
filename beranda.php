<?php
	include 'menu2.php';
	$curl = curl_init();
	curl_setopt_array($curl, array(
		CURLOPT_URL => 'http://localhost:8080/penjualan/api.php/records/produk',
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

<h3>Beranda</h3><br>

<div class="row">
	<?php foreach ($data->records as $x) { ?>
		<div class="col-md-4">
			<div class="card">
				<div class="card-body text-center">
					<h3><?= $x->nama ?></h3>
					<p>Rp <?= $x->harga ?></p>
					<button type="button" class="btn btn-sm btn-info keranjang" data-toggle="modal" data-target="#modalKeranjang"
						data-id="<?= $x->id_produk ?>"
						data-nama="<?= $x->nama ?>"
						data-harga="<?= $x->harga ?>"
					>
						Tambah ke Keranjang
					</button>
				</div>
			</div>
		</div>
	<?php } ?>
</div>

<div class="modal fade" id="modalKeranjang">
	<div class="modal-dialog modal-sm">
		<form class="modal-content" method="POST" action="beranda-keranjang.php">
			<div class="modal-header">
				<h4 class="modal-title">Tambah ke Keranjang</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<input type="hidden" name="id" id="id">
				<div class="form-group">
					<label style="font-weight: 600;">Nama Produk</label>
					<p id="nama"></p>
				</div>
				<div class="form-group">
					<label style="font-weight: 600;">Harga</label>
					<p id="harga"></p>
				</div>
				<div class="form-group">
					<label style="font-weight: 600;">Jumlah</label>
					<input type="number" name="jumlah" class="form-control" value="1" required>
				</div>
			</div>
			<div class="modal-footer">
				<button type="submit" class="btn btn-primary">Oke</button>
			</div>
		</form>
	</div>
</div>

<script>
	$(document).on('click', '.keranjang', function () {
		$('#id').val($(this).data('id'))
		$('#nama').html($(this).data('nama'))
		$('#harga').html('Rp '+$(this).data('harga'))
	})
</script>

</div>
</body>
</html>