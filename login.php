<!DOCTYPE html>
<html>
<head>
    <title>Login Inventaris Lab</title>
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <div class="container-login">

        <!-- BAGIAN KIRI -->
        <div class="bagian-kiri">
            <h1>INVENTARIS LAB</h1>
            <p>Sistem Informasi Inventaris Laboratorium</p>
        </div>

        <!-- BAGIAN KANAN -->
        <div class="bagian-kanan">

            <h2>LOGIN</h2>

            <form action="proseslogin.php" method="POST">

                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username"
                    class="form-control"
                    placeholder="Masukkan Username" required>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password"
                    class="form-control"
                    placeholder="Masukkan Password" required>
                </div>

                <button type="submit" class="btn-login">
                    LOGIN
                </button>

            </form>

        </div>

    </div>

</body>
	<style>
        
		* {
			box-sizing: border-box;
		}

		body {
			margin: 0;
			font-family: 'Open Sans', Arial, sans-serif;
			background: #f0f3f8;
			min-height: 100vh;
			display: flex;
			justify-content: center;
			align-items: center;
		}

		/* CONTAINER */
		.container-login {
			display: flex;
			width: 900px;
			min-height: 500px;
			margin: 30px auto;
			background: white;
			border-radius: 20px;
			overflow: hidden;
			box-shadow: 0 15px 45px rgba(31, 45, 61, 0.12);
		}

		/* BAGIAN KIRI */
		.bagian-kiri {
			width: 48%;
			background: linear-gradient(145deg, #123f3a, #159b82);
			color: white;
			display: flex;
			flex-direction: column;
			justify-content: center;
			align-items: center;
			padding: 45px;
			text-align: center;
			position: relative;
			overflow: hidden;
		}

		/* DEKORASI */
		.bagian-kiri::before {
			content: "";
			position: absolute;
			width: 280px;
			height: 280px;
			border: 45px solid rgba(255,255,255,0.07);
			border-radius: 50%;
			top: -110px;
			left: -100px;
		}

		.bagian-kiri::after {
			content: "";
			position: absolute;
			width: 220px;
			height: 220px;
			background: rgba(255,255,255,0.06);
			border-radius: 50%;
			bottom: -100px;
			right: -70px;
		}

		.bagian-kiri h1 {
			font-size: 31px;
			font-weight: 800;
			letter-spacing: 2px;
			margin-bottom: 15px;
			z-index: 1;
		}

		.bagian-kiri p {
			font-size: 15px;
			line-height: 1.8;
			color: #e0f5ef;
			z-index: 1;
		}

		/* BAGIAN KANAN */
		.bagian-kanan {
			width: 52%;
			padding: 65px 55px;
			display: flex;
			flex-direction: column;
			justify-content: center;
		}

		.bagian-kanan h2 {
			font-size: 30px;
			font-weight: 800;
			color: #203b38;
			margin-bottom: 8px;
			text-align: left;
		}

		.bagian-kanan h2::after {
			content: "";
			display: block;
			width: 45px;
			height: 4px;
			background: #19a58b;
			border-radius: 5px;
			margin-top: 12px;
			margin-bottom: 30px;
		}

		/* FORM */
		.form-group {
			margin-bottom: 24px;
		}

		.form-group label {
			display: block;
			font-size: 14px;
			font-weight: 700;
			color: #354a47;
			margin-bottom: 10px;
		}

		.form-control {
			height: 48px;
			border: 1px solid #dce5e3;
			border-radius: 9px;
			padding: 10px 15px;
			background: #f9fbfb;
			font-size: 14px;
			transition: 0.3s;
		}

		.form-control:focus {
			background: white;
			border-color: #19a58b;
			box-shadow: 0 0 0 4px rgba(25,165,139,0.10);
			outline: none;
		}

		/* BUTTON */
		.btn-login {
			width: 100%;
			height: 48px;
			background: #159b82;
			color: white;
			border: none;
			border-radius: 9px;
			font-size: 15px;
			font-weight: bold;
			cursor: pointer;
			transition: 0.3s;
			margin-top: 10px;
		}

		.btn-login:hover {
			background: #107965;
			box-shadow: 0 7px 18px rgba(21,155,130,0.25);
			transform: translateY(-2px);
		}

		/* RESPONSIVE */
		@media screen and (max-width: 700px) {
			body {
				padding: 15px 0;
			}

			.container-login {
				width: 92%;
				margin: auto;
				flex-direction: column;
			}

			.bagian-kiri,
			.bagian-kanan {
				width: 100%;
			}

			.bagian-kiri {
				min-height: 200px;
				padding: 30px 20px;
			}

			.bagian-kiri h1 {
				font-size: 25px;
			}

			.bagian-kanan {
				padding: 35px 25px;
			}

			.bagian-kanan h2 {
				font-size: 25px;
			}
		}

    </style>
</html>