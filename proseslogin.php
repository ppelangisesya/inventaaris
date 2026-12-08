<?php
	include 'koneksi.php';

	$username = $_POST['username'];
	$password = $_POST['password'];

	$query = mysqli_query($koneksi, "SELECT * FROM tb_login 
	WHERE username='$username' AND password='$password'");

	if(mysqli_num_rows($query) > 0){
		header("Location: inventaris.php");
		exit;
	}else{
		echo "<script>
			alert('Username atau Password salah!');
			window.location='login.php';
		</script>";
}
?>