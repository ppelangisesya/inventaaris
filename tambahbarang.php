<?php
	include 'koneksi.php';

	$KodeBarang = $_POST['KodeBarang'];
	$NamaBarang = $_POST['NamaBarang'];
	$Kategori = $_POST['Kategori'];
	$LokasiPenyimpanan = $_POST['LokasiPenyimpanan'];
	$Kondisi = $_POST['Kondisi'];
	$StatusKetersediaan = $_POST['StatusKetersediaan'];

	$query = mysqli_prepare($koneksi,
		"INSERT INTO tb_datainventaris
		(kodebarang, namabarang, kategori, lokasi, kondisi, status)
		VALUES (?, ?, ?, ?, ?, ?)");

	mysqli_stmt_bind_param($query, "ssssss",
		$KodeBarang,
		$NamaBarang,
		$Kategori,
		$LokasiPenyimpanan,
		$Kondisi,
		$StatusKetersediaan
	);

	if (mysqli_stmt_execute($query)) {
		echo "berhasil";
	} else {
		echo "gagal";
	}
?>