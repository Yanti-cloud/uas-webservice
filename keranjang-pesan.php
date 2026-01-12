<?php
session_start();
$id = $_SESSION['id'];
$pengiriman = $_POST['pengiriman'];

$curl = curl_init();
curl_setopt_array($curl, array(
	CURLOPT_URL => 'http://localhost:8080/penjualan/api.php/records/pesanan',
	CURLOPT_RETURNTRANSFER => true,
	CURLOPT_ENCODING => '',
	CURLOPT_MAXREDIRS => 10,
	CURLOPT_TIMEOUT => 0,
	CURLOPT_FOLLOWLOCATION => true,
	CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
	CURLOPT_CUSTOMREQUEST => 'POST',
	CURLOPT_POSTFIELDS => array('id_pelanggan' => $id, 'pengiriman' => $pengiriman, 'status' => 'Proses'),
));
$response = curl_exec($curl);
curl_close($curl);

$curl2 = curl_init();
curl_setopt_array($curl2, array(
	CURLOPT_URL => 'http://localhost:8080/penjualan/api.php/records/pesanan?order=id_pesanan,desc',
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

$id_pesanan = $data2->records[0]->id_pesanan;

$curl3 = curl_init();
curl_setopt_array($curl3, array(
	CURLOPT_URL => 'http://localhost:8080/penjualan/api.php/records/keranjang?filter=id_pelanggan,eq,'.$id,
	CURLOPT_RETURNTRANSFER => true,
	CURLOPT_ENCODING => '',
	CURLOPT_MAXREDIRS => 10,
	CURLOPT_TIMEOUT => 0,
	CURLOPT_FOLLOWLOCATION => true,
	CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
	CURLOPT_CUSTOMREQUEST => 'GET',
));
$response3 = curl_exec($curl3);
curl_close($curl3);
$data3 = json_decode($response3);

foreach ($data3->records as $x) {
	$curl4 = curl_init();
	curl_setopt_array($curl4, array(
		CURLOPT_URL => 'http://localhost:8080/penjualan/api.php/records/pesanan_detail',
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_ENCODING => '',
		CURLOPT_MAXREDIRS => 10,
		CURLOPT_TIMEOUT => 0,
		CURLOPT_FOLLOWLOCATION => true,
		CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		CURLOPT_CUSTOMREQUEST => 'POST',
		CURLOPT_POSTFIELDS => array('id_pesanan' => $id_pesanan, 'id_produk' => $x->id_produk, 'jumlah' => $x->jumlah),
	));
	$response4 = curl_exec($curl4);
	curl_close($curl4);

	$curl5 = curl_init();
	curl_setopt_array($curl5, array(
		CURLOPT_URL => 'http://localhost:8080/penjualan/api.php/records/keranjang/'.$x->id_keranjang,
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_ENCODING => '',
		CURLOPT_MAXREDIRS => 10,
		CURLOPT_TIMEOUT => 0,
		CURLOPT_FOLLOWLOCATION => true,
		CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		CURLOPT_CUSTOMREQUEST => 'DELETE',
	));
	$response5 = curl_exec($curl5);
	curl_close($curl5);
}

header('Location: keranjang.php?pesan=1');
die();