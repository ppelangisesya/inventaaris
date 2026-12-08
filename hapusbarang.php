<?php
	include 'koneksi.php';

	$KodeBarang = $_POST['KodeBarang'];

	$query = mysqli_prepare($koneksi,
		"DELETE FROM tb_datainventaris
		WHERE kodebarang = ?");

	mysqli_stmt_bind_param($query, "s", $KodeBarang);

	if (mysqli_stmt_execute($query)) {
		echo "berhasil";
	} else {
		echo "gagal";
	}
?>