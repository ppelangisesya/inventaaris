<?php
	include ('koneksi.php');
	$QueryDataLab = mysqli_query($koneksi, "select * from tb_datainventaris");
	?>
<!DOCTYPE html>
<html>
    <head>
      <title>WEBSITE INVENTARIS LABORATORIUM</title>

      <link href="assets/css/bootstrap.min.css" rel="stylesheet">
	  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
 
    </head>

    <body>

        <!-- bagian header template
        <header>
            <h1 class="judul">WEBSITE INVENTARIS LABORATORIUM</h1>
        </header>
        akhir bagian header template -->

        <!-- MY APPS -->
        <div class="lab">
            INVENTARIS LABORATORIUM
        </div>
        <!-- akhir MY APPS -->


        <div class="wrap">

            <!-- bagian menu -->
            <nav class="menu">
                <ul>
					<li>
                        <a href="dashboard.php">
						<i class="bi bi-house-door-fill"></i>
						DASHBOARD</a>
                    </li>
					
                    <li>
                        <a href="inventaris.php">
						<i class="bi bi-box-seam-fill"></i>
						INVENTARIS</a>
                    </li>

                    <li>
                        <a href="peminjaman.php">
						<i class="bi bi-calendar-check-fill"></i>
						PEMINJAMAN</a>
                    </li>
					
					<li>
                        <a href="pengembalian.php">
						<i class="bi bi-arrow-repeat"></i>
						PENGEMBALIAN</a>
                    </li>
					
					<li>
                        <a href="laporan.php">
						<i class="bi bi-bar-chart-fill"></i>
						LAPORAN</a>
                    </li>
					
					<li>
						<a href="#" data-bs-toggle="modal" data-bs-target="#RenderLogout">
						<i class="bi bi-box-arrow-right"></i>
							LOGOUT
						</a>
					</li>
                </ul>
            </nav>
            <!-- akhir bagian menu -->


            <!-- bagian konten -->
            <div class="blog">

                <div class="conteudo">

                  <div class="judul-tabel">  
					<h1>Data Barang Laboratorium</h1>
						<button type="button" class="btn btn-sm btn-primary"
						data-bs-toggle="modal"
						data-bs-target="#RenderTambahBarang">
						+Tambah Data 
						</button>
				  </div>

                    <table class="table">

                        <thead>
                            <tr>
                                <th>No</th>
								<th>Kode Barang</th>
								<th>Nama Barang</th>
								<th>Kategori</th>
                                <th>Lokasi</th>
								<th>kondisi</th>
                                <th>Status</th>
                                <th>Tools</th>
                            </tr>
                        </thead>

                        <tbody id="RenderTable">
							<?php
							$no = 1;
							while ($row = mysqli_fetch_array($QueryDataLab)) {
							?>
								<tr>
									<td><?= $no++; ?></td>
									<td><?= htmlspecialchars($row['kodebarang']); ?></td>
									<td><?= htmlspecialchars($row['namabarang']); ?></td>
									<td><?= htmlspecialchars($row['kategori']); ?></td>
									<td><?= htmlspecialchars($row['lokasi']); ?></td>
									<td><?= htmlspecialchars($row['kondisi']); ?></td>
									<td><?= htmlspecialchars($row['status']); ?></td>
									<td>
										<button type="button" class="btn btn-sm btn-warning btn-update"
											data-kode="<?= htmlspecialchars($row['kodebarang']); ?>"
											data-nama="<?= htmlspecialchars($row['namabarang']); ?>"
											data-kategori="<?= htmlspecialchars($row['kategori']); ?>"
											data-lokasi="<?= htmlspecialchars($row['lokasi']); ?>"
											data-kondisi="<?= htmlspecialchars($row['kondisi']); ?>"
											data-status="<?= htmlspecialchars($row['status']); ?>">
											<i class="bi bi-pencil-square"></i>
												Update 
										</button>

										<button type="button" class="btn btn-sm btn-danger btn-delete"
											data-kode="<?= htmlspecialchars($row['kodebarang']); ?>">
											<i class="bi bi-trash-fill"></i>
												Delete
										</button>
									</td>
								</tr>
							<?php
							}
							?>
						</tbody>
                    </table>
					
				<!--form tambah barang-->
					
				<div class="modal fade" id="RenderTambahBarang" tabindex="-1">
					<div class="modal-dialog">
						<div class="modal-content">
							<div class="modal-header">
								<h3 class="modal-title"> Form Tambah Barang</h3>
								  <div class="btn-close">
									<button type="button"
											data-bs-dismiss="modal">
											&times;
									</button>
								  </div>
							</div>
							<form id="formaddbarang">
								<div class="modal-body">
									<div class="form-group">
										<label> Kode Barang</label>
										<input type="text" id="KodeBarang"
												class="form-control" required/>
									</div>
												
									<div class="form-group">
										<label> Nama barang </label>
										<input type="text" id="NamaBarang"
												class="form-control" required/>
									</div>
									
									<div class="form-group">
										<label> Kategori </label>
										<input type="text" id="Kategori"
												class="form-control" required/>
									</div>
									
									<div class="form-group">
										<label> Lokasi Penyimpanan </label>
										<input type="text" id="Lokasi"
												class="form-control" required/>
									</div>
									
									<div class="form-group">
										<label> Kondisi </label>
										<input type="text" id="Kondisi"
												class="form-control" required/>
									</div>
									
									<div class="form-group">
										<label> Status Ketersediaan </label>
										<input type="text" id="Status"
												class="form-control" required/>
									</div>
												
									<div class="modal-footer">
										<button type="submit" class="btn btn-sm btn-primary"> 
											Simpan 
										</button>
									</div>
													
								</div>
							</form>
						</div>
					</div>			
				</div>
				
				<!--form update barang-->
				
				<div class="modal fade" id="RenderUpdateBarang" tabindex="-1">
					<div class="modal-dialog">
						<div class="modal-content">
							<div class="modal-header">
								<h3 class="modal-title"> Form Update Barang</h3>
								  <div class="btn-close">
									<button type="button"
											data-bs-dismiss="modal">
											&times;
									</button>
								  </div>
							</div>
							<form id="formupdatebarang">
								<div class="modal-body">
									<div class="form-group">
										<label> Kode Barang</label>
										<input type="text" id="EditKodeBarang"
												class="form-control" required/>
									</div>
												
									<div class="form-group">
										<label> Nama barang </label>
										<input type="text" id="EditNamaBarang"
												class="form-control" required/>
									</div>
									
									<div class="form-group">
										<label> Kategori </label>
										<input type="text" id="EditKategori"
												class="form-control" required/>
									</div>
									
									<div class="form-group">
										<label> Lokasi Penyimpanan </label>
										<input type="text" id="EditLokasi"
												class="form-control" required/>
									</div>
									
									<div class="form-group">
										<label> Kondisi </label>
										<input type="text" id="EditKondisi"
												class="form-control" required/>
									</div>
									
									<div class="form-group">
										<label> Status Ketersediaan </label>
										<input type="text" id="EditStatus"
												class="form-control" required/>
									</div>
												
									<div class="modal-footer">
										<button type="submit" class="btn btn-sm btn-primary"> 
											Simpan 
										</button>
									</div>
													
								</div>
							</form>
						</div>
					</div>			
				</div>
				
				<!-- form logout -->
				<div class="modal fade" id="RenderLogout" tabindex="-1">
					<div class="modal-dialog modal-dialog-centered">
						<div class="modal-content">

							<div class="modal-body text-center p-4">

								<h1 style="color: orange;">ⓘ</h1>

								<h5>Keluar dari Akun?</h5>

								<p>Apakah Anda yakin ingin logout dari sistem?</p>

								<form action="logout.php" method="POST">

									<button type="button"
										class="btn btn-outline-secondary"
										data-bs-dismiss="modal">
										Batal
									</button>

									<button type="submit" class="btn btn-sm btn-primary">
										Logout
									</button>

								</form>

							</div>

						</div>
					</div>
				</div>
				<!-- akhir bagian konten -->

				</div>
			</div>
		</div>

      <script src="assets/js/jquery-4.0.0.min.js"></script>
      <script src="assets/js/bootstrap.min.js"></script>
      <script>
	$(document).ready(function(){
			function escapeHTML(text) {
				return $("<div>").text(text).html();
			}
	  <!--tambah data barang-->
		$("#formaddbarang").on("submit", function(e){
			e.preventDefault();

			let KodeBarang = $("#KodeBarang").val();
			let NamaBarang = $("#NamaBarang").val();
			let Kategori = $("#Kategori").val();
			let LokasiPenyimpanan = $("#Lokasi").val();
			let Kondisi = $("#Kondisi").val();
			let StatusKetersediaan = $("#Status").val();

			$.ajax({
				url: "tambahbarang.php",
				type: "POST",
				data: {
					KodeBarang: KodeBarang,
					NamaBarang: NamaBarang,
					Kategori: Kategori,
					LokasiPenyimpanan: LokasiPenyimpanan,
					Kondisi: Kondisi,
					StatusKetersediaan: StatusKetersediaan
				},

				success: function(response){

					if(response.trim() == "berhasil"){
						let no = $("#RenderTable tr").length + 1;
						let TambahData = `
							<tr>
								<td>${no}</td>
								<td>${escapeHTML(KodeBarang)}</td>
								<td>${escapeHTML(NamaBarang)}</td>
								<td>${escapeHTML(Kategori)}</td>
								<td>${escapeHTML(LokasiPenyimpanan)}</td>
								<td>${escapeHTML(Kondisi)}</td>
								<td>${escapeHTML(StatusKetersediaan)}</td>
								<td>
									<button type="button" class="btn btn-sm btn-warning btn-update"
										data-kode="${escapeHTML(KodeBarang)}"
										data-nama="${escapeHTML(NamaBarang)}"
										data-kategori="${escapeHTML(Kategori)}"
										data-lokasi="${escapeHTML(LokasiPenyimpanan)}"
										data-kondisi="${escapeHTML(Kondisi)}"
										data-status="${escapeHTML(StatusKetersediaan)}">
										<i class="bi bi-pencil-square"></i>
										Update
									</button>

									<button type="button" class="btn btn-sm btn-danger btn-delete"
										data-kode="${escapeHTML(KodeBarang)}">
										<i class="bi bi-trash-fill"></i>
										Delete
									</button>
								</td>
							</tr>`;

						$("#RenderTable").append(TambahData);
						bootstrap.Modal.getOrCreateInstance(
							document.getElementById("RenderTambahBarang")
						).hide();

						$("#formaddbarang")[0].reset();

					} else {
						alert("Data gagal ditambahkan! Periksa kode barang.");
					}
				}	
			});
		});

	  <!--ambil data buat update-->
		$(document).on("click", ".btn-update", function(){

			$("#EditKodeBarang").val($(this).attr("data-kode"));
			$("#EditNamaBarang").val($(this).attr("data-nama"));
			$("#EditKategori").val($(this).attr("data-kategori"));
			$("#EditLokasi").val($(this).attr("data-lokasi"));
			$("#EditKondisi").val($(this).attr("data-kondisi"));
			$("#EditStatus").val($(this).attr("data-status"));

			bootstrap.Modal.getOrCreateInstance(
				document.getElementById("RenderUpdateBarang")
			).show();

		});

	  <!--proses update-->
		$("#formupdatebarang").on("submit", function(e){
			e.preventDefault();

			let KodeBarang = $("#EditKodeBarang").val();
			let NamaBarang = $("#EditNamaBarang").val();
			let Kategori = $("#EditKategori").val();
			let Lokasi = $("#EditLokasi").val();
			let Kondisi = $("#EditKondisi").val();
			let Status = $("#EditStatus").val();

			$.ajax({
				url: "updatebarang.php",
				type: "POST",
				data: {
					KodeBarang: KodeBarang,
					NamaBarang: NamaBarang,
					Kategori: Kategori,
					Lokasi: Lokasi,
					Kondisi: Kondisi,
					Status: Status
				},

				success: function(response){

					if(response.trim() == "berhasil"){
						$("#RenderTable tr").each(function(){
							let tombol = $(this).find(".btn-update");

							if(tombol.attr("data-kode") == KodeBarang){

								$(this).find("td:eq(2)").text(NamaBarang);
								$(this).find("td:eq(3)").text(Kategori);
								$(this).find("td:eq(4)").text(Lokasi);
								$(this).find("td:eq(5)").text(Kondisi);
								$(this).find("td:eq(6)").text(Status);

								tombol.attr("data-nama", NamaBarang);
								tombol.attr("data-kategori", Kategori);
								tombol.attr("data-lokasi", Lokasi);
								tombol.attr("data-kondisi", Kondisi);
								tombol.attr("data-status", Status);
							}

						});

						bootstrap.Modal.getOrCreateInstance(
							document.getElementById("RenderUpdateBarang")
						).hide();

						alert("Data berhasil diperbarui!");

					} else {
						alert("Data gagal diperbarui!");
					}
				}
			});
	});

	  <!--delete data-->
		$(document).on("click", ".btn-delete", function(){

			let tombol = $(this);
			let KodeBarang = tombol.attr("data-kode");

			if(confirm("Apakah kamu yakin ingin menghapus data barang ini?")){

				$.ajax({
					url: "hapusbarang.php",
					type: "POST",
					data: {
						KodeBarang: KodeBarang
					},

					success: function(response){

						if(response.trim() == "berhasil"){

							tombol.closest("tr").remove();
							
							<!--atur ulang no tb-->
							$("#RenderTable tr").each(function(index){
								$(this).find("td:first").text(index + 1);
							});

						} else {
							alert("Data gagal dihapus!");
						}

					}
				});

			}

		});

	});
      </script>

    </body>


    <!-- CSS -->
    <style>

        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap');

		* {
			box-sizing: border-box;
		}

		body {
			background: #f1f6f6;
			margin: 0;
			font-family: 'Poppins', sans-serif;
			color: #334155;
		}

		/* header */
		header {
			background: #ffffff;
			text-align: center;
			padding: 18px;
			border-bottom: 1px solid #e5eeee;
		}

		header .judul {
			font-size: 20px;
			font-weight: 700;
			color: #075e55;
			margin: 0;
		}

		/* lab */
		.lab {
			width: 100%;
			background: linear-gradient(120deg, #58bdb2, #81cdc6);
			color: white;
			text-align: left;
			padding: 22px 30px;
			font-size: 20px;
			font-weight: 700;
			letter-spacing: 1px;
		}

		/* wrapper */
		.wrap {
			width: 100%;
			min-height: calc(100vh - 130px);
			margin: 0;
			padding: 0;
			display: flex;
			align-items: stretch;
		}

		/* sidebar */
		nav.menu {
			width: 250px;
			flex-shrink: 0;
		}

		nav.menu ul {
			list-style: none;
			padding: 20px 12px;
			margin: 0;
			width: 100%;
			height: 100%;
			min-height: calc(100vh - 130px);
			background: #075e55;
		}

		nav.menu ul li {
			width: 100%;
			margin-bottom: 8px;
		}

		nav.menu ul a {
			display: block;
			padding: 16px 18px;
			color: #e8fffc;
			font-size: 13px;
			font-weight: 600;
			letter-spacing: 0.5px;
			text-decoration: none;
			border-radius: 9px;
			transition: 0.3s;
		}

		nav.menu ul a:hover {
			background: #16a085;
			color: white;
			padding-left: 25px;
		}

		/* konten */
		.blog {
			flex: 1;
			min-width: 0;
		}

		.conteudo {
			width: 100%;
			min-height: calc(100vh - 130px);
			padding: 30px;
			margin: 0;
			background: #f1f6f6;
			border: none;
			box-shadow: none;
		}

		/* judul tabel */
		.conteudo h1 {
			font-size: 23px;
			font-weight: 600;
			color: #164e47;
			margin: 0;
		}

		.judul-tabel {
			display: flex;
			justify-content: space-between;
			align-items: center;
			margin-bottom: 25px;
			padding: 5px 0;
		}

		/* tabel*/
		.table {
			width: 100%;
			background: white;
			border-collapse: separate;
			border-spacing: 0;
			border: none;
			border-radius: 10px;
			overflow: hidden;
			box-shadow: 0 2px 10px rgba(0,0,0,0.04);
		}

		/* header table */
		.table thead {
			background: #087c70;
			color: white;
		}

		.table thead th {
			padding: 17px 13px;
			font-size: 13px;
			font-weight: 600;
			text-align: center;
			vertical-align: middle;
			border: none;
			border-bottom: 3px solid #16a085;
		}

		/* isi tabel */
		.table tbody td {
			padding: 16px 13px;
			font-size: 13px;
			color: #475569;
			text-align: center;
			vertical-align: middle;
			border: none;
			border-bottom: 1px solid #e9eeee;
		}

		/* warna baris */
		.table tbody tr:nth-child(even) {
			background: #f3f9f8;
		}

		.table tbody tr:nth-child(odd) {
			background: #ffffff;
		}

		/* efek hover */
		.table tbody tr:hover {
			background: #e1f3f0;
			transition: 0.2s;
		}

		/* bris terakhir */
		.table tbody tr:last-child td {
			border-bottom: none;
		}

		/* tombol */
		.btn {
			border-radius: 6px;
			font-family: 'Poppins', sans-serif;
			font-size: 11px;
			font-weight: 600;
			padding: 7px 12px;
			transition: 0.2s;
		}

		.btn-primary {
			background: #087c70;
			border-color: #087c70;
			color: white;
		}

		.btn-primary:hover {
			background: #065e55;
			border-color: #065e55;
			color: white;
		}

		/* modal */
		.modal-content {
			border: none;
			border-radius: 12px;
			overflow: hidden;
			box-shadow: 0 10px 35px rgba(0,0,0,0.15);
		}

		.modal-header {
			background: #087c70;
			color: white;
			padding: 18px 22px;
		}

		.modal-header .modal-title {
			font-size: 18px;
			font-weight: 600;
		}

		.modal-body {
			padding: 22px;
		}

		.modal-body .form-group {
			margin-bottom: 15px;
		}

		.modal-body label {
			display: block;
			font-size: 13px;
			font-weight: 600;
			color: #334155;
			margin-bottom: 7px;
		}

		.form-control {
			border: 1px solid #d6e3e2;
			border-radius: 7px;
			padding: 10px 12px;
			font-size: 13px;
		}

		.form-control:focus {
			border-color: #16a085;
			box-shadow: 0 0 0 3px rgba(22,160,133,0.12);
		}

		.modal-footer {
			padding: 15px 0 0;
			border-top: none;
		}


		/* responsive */
		@media screen and (max-width: 900px) {
			nav.menu {
				width: 200px;
			}

			.conteudo {
				padding: 20px;
				overflow-x: auto;
			}

			.table {
				min-width: 750px;
			}
		}
		
		/* icon sidebar */
		nav.menu ul a i {
			font-size: 20px;
			margin-right: 15px;
			width: 25px;
			display: inline-block;
			text-align: center;
		}

		/* icon tombol */
		.btn i {
			margin-right: 5px;
			font-size: 13px;
		}

		@media screen and (max-width: 600px) {
			.wrap {
				display: block;
			}

			nav.menu {
				width: 100%;
			}

			nav.menu ul {
				min-height: auto;
				padding: 10px;
			}

			nav.menu ul a {
				padding: 12px;
			}

			.conteudo {
				padding: 15px;
				overflow-x: auto;
			}

			.judul-tabel {
				gap: 10px;
				flex-wrap: wrap;
			}

			.conteudo h1 {
				font-size: 19px;
			}
		}

    </style>

</html>