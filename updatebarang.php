<?php
	include 'koneksi.php';

	$KodeBarang = $_POST['KodeBarang'];
	$NamaBarang = $_POST['NamaBarang'];
	$Kategori = $_POST['Kategori'];
	$Lokasi = $_POST['Lokasi'];
	$Kondisi = $_POST['Kondisi'];
	$Status = $_POST['Status'];

	$query = mysqli_prepare($koneksi,
		"UPDATE tb_datainventaris SET
		namabarang = ?,
		kategori = ?,
		lokasi = ?,
		kondisi = ?,
		status = ?
		WHERE kodebarang = ?");

	mysqli_stmt_bind_param($query, "ssssss",
		$NamaBarang,
		$Kategori,
		$Lokasi,
		$Kondisi,
		$Status,
		$KodeBarang
	);

	if (mysqli_stmt_execute($query)) {
		echo "berhasil";
	} else {
		echo "gagal";
	}
?>