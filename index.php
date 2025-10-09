<?php

//	Instruksi Kerja Nomor 1.
//	Variabel $kendaraan berisi data jenis kendaraan yang dipesan dalam bentuk array satu dimensi.
//  ....
$kendaraan = array("Sedan", "Minivan", "Minibus", "Sepeda Motor", "Pickup");


//	Instruksi Kerja Nomor 2.
//	Mengurutkan array $kendaraan secara Ascending.
//  ....
sort($kendaraan);

//	Instruksi Kerja Nomor 6.
//fungsi ini digunakan untuk menghitung biaya sewa taxi online dengan rumus (biaya sewa = biaya platform + (jarak * biaya sewa per km))
function hitung_sewa($biayaPlatform, $jarak, $biayaSewaPerKm)
{
	//fungsi 
	$hitung_sewa = $biayaPlatform + ($jarak * $biayaSewaPerKm);
	return $hitung_sewa;
}
?>

<!DOCTYPE html>
<html>

<head>
	<title>Pemesanan Taxi Online</title>
	<!-- Instruksi Kerja Nomor 4. -->
	<!-- Menghubungkan dengan library/berkas CSS. -->
	<link rel="stylesheet" type="text/css" href="css/bootstrap.css">
</head>

<body>
	<div class="container border">
		<!-- Header with logo and title side by side -->
		<div style="display: flex; align-items: center; margin-bottom: 20px;">
			<!-- Instruksi Kerja Nomor 5. -->
			<!-- Menampilkan logo Taxi Online -->
			<img src="gambar/logo.jpg" alt="Logo Taxi Online" width="50" height="50" style="margin-right: 15px;">
			<!-- Menampilkan judul halaman -->
			<h3 style="margin: 0;">Pemesanan Taxi Online</h3>
		</div>



		<!-- Form untuk memasukkan data pemesanan. -->
		<form action="index.php" method="post" id="formPemesanan">
			<div class="row">
				<!-- Masukan data nama pelanggan. Tipe data text. -->
				<div class="col-lg-2"><label for="nama">Nama Pelanggan:</label></div>
				<div class="col-lg-2"><input type="text" id="nama" name="nama"></div>
			</div>
			<div class="row">
				<!-- Masukan data nomor HP pelanggan. Tipe data number. -->
				<div class="col-lg-2"><label for="nomor">Nomor HP:</label></div>
				<div class="col-lg-2"><input type="number" id="noHP" name="noHP" maxlength="16"></div>
			</div>
			<div class="row">
				<!-- Masukan pilihan jenis kendaraan. -->
				<div class="col-lg-2"><label for="tipe">Jenis Kendaraan:</label></div>
				<div class="col-lg-2">
					<select id="kendaraan" name="kendaraan">
						<option value="">- Jenis kendaraan -</option>
						<?php
						//	Instruksi Kerja Nomor 3.
						//	Menampilkan dropdown pilihan jenis kendaraan berdasarkan data pada array $kendaraan menggunakan perulangan.
						for ($i = 0; $i < count($kendaraan); $i++) {
							echo "<option value='{$kendaraan[$i]}'>{$kendaraan[$i]}</option>";
						}
						?>
					</select>
				</div>
			</div>

			<div class="row">
				<!-- Masukan data Jarak Tempuh. Tipe data number. -->
				<div class="col-lg-2"><label for="nomor">Jarak:</label></div>
				<div class="col-lg-2"><input type="number" id="jarak" name="jarak" maxlength="4"></div>
			</div>
			<div class="row">
				<!-- Tombol Submit -->
				<div class="col-lg-2">
					<button class="btn btn-primary" type="submit" form="formPemesanan" value="Pesan" name="Pesan">
						Pesan
					</button>
				</div>
				<div class="col-lg-2"></div>
			</div>
		</form>
	</div>
	<?php

	if (isset($_POST['Pesan'])) {

		//	Variabel $dataPesanan berisi data-data pemesanan dari form dalam bentuk array.
	
		$dataPesanan = array(
			'nama' => $_POST['nama'],
			'noHP' => $_POST['noHP'],
			'kendaraan' => $_POST['kendaraan'],
			'jarak' => $_POST['jarak']
		);

		// Instruksi Kerja Nomor 7
		// Simpan jarak yang telah dimasukkan oleh pengguna dalam variabel $jarak_tempuh
		// ...
		if (isset($_POST["submit"])) {
			$jarak_tempuh = $_POST["jarak"];
		} else {
			// Nilai default jika form belum disubmit jadi 0
			$jarak_tempuh = 0;
		}


		// Instruksi Kerja Nomor 8 (Percabangan)
		// Gunakan pencabangan untuk menentukan biaya platform dan biaya sewa per kilometer
		// Simpan biaya platform dan biaya sewa per kilometer dalam variabel $biaya_platform dan $sewa_per_km
		if ($dataPesanan['kendaraan'] == "Sedan") {
			$biaya_platform = 10000;
			$sewa_per_km = 5000;
		} elseif ($dataPesanan['kendaraan'] == "Minivan") {
			$biaya_platform = 12000;
			$sewa_per_km = 6000;
		} elseif ($dataPesanan['kendaraan'] == "Minibus") {
			$biaya_platform = 15000;
			$sewa_per_km = 10000;
		} elseif ($dataPesanan['kendaraan'] == "Sepeda Motor") {
			$biaya_platform = 5000;
			$sewa_per_km = 3000;
		} elseif ($dataPesanan['kendaraan'] == "Pickup") {
			$biaya_platform = 15000;
			$sewa_per_km = 8000;
		} else {
			$biaya_platform = 0;
			$sewa_per_km = 0;
		}


		// Instruksi kerja Nomor 9
		// Gunakan fungsi hitung_sewa untuk menghitung biaya sewa
		// Simpan hasil perhitungan fungsi dalam variabel $biaya_sewa
		// ...
		$biaya_sewa = hitung_sewa($biaya_platform, $dataPesanan['jarak'], $sewa_per_km);


		// Instruksi Kerja Nomor 10.
		// Simpan data pemesanan yang ke dalam file JSON
		// ...
		//lokasi file json
		//mendapatkan content json
		$dataJson = file_get_contents("data/data.json");

		//mengubah json ke array menggunakan built in function json_decode
		//parameter pertama adalah string json yang akan diubah, kedua true agar data json diubah ke array asosiatif
		$array = json_decode($dataJson, true);

		//variable array baru untuk dimasukkan
		$newArray = array(
			"nama_pelanggan" => $_POST["nama"],
			"nomor_hp" => $_POST["noHP"],
			"jenis_kendaraan" => $_POST["kendaraan"],
			"jarak" => $_POST["jarak"],
			"total" => $biaya_sewa,
		);


		//memasukkan isi array baru ke array lama
		array_push($array, $newArray);

		//mengembalikan data array ke json
		$dataJson = json_encode($array, JSON_PRETTY_PRINT);


		//menulis update json ke file json
		file_put_contents("data/data.json", $dataJson);

	}

	// Menampilkan history - selalu menampilkan data yang ada di file JSON
	if (file_exists("data/data.json")) {
		$dataJson = file_get_contents("data/data.json");
		$jsonData = json_decode($dataJson, true);

		if ($jsonData && count($jsonData) > 0) {
			echo "<br/><div class='container'><h4>Riwayat Pemesanan:</h4>";

			for ($i = 0; $i < count($jsonData); $i++) {
				$nama = $jsonData[$i]["nama_pelanggan"];
				$nomor_hp = $jsonData[$i]["nomor_hp"];
				$jenis_kendaraan = $jsonData[$i]["jenis_kendaraan"];
				$jarak = $jsonData[$i]["jarak"];
				$total = $jsonData[$i]["total"];

				echo "
					<div class='border p-2 mb-2'>
						<div class='row'>
							<div class='col-lg-2'>Nama Pelanggan:</div>
							<div class='col-lg-2'>" . $nama . "</div>
						</div>
						<div class='row'>
							<div class='col-lg-2'>Nomor HP:</div>
							<div class='col-lg-2'>" . $nomor_hp . "</div>
						</div>
						<div class='row'>
							<div class='col-lg-2'>Jenis Kendaraan:</div>
							<div class='col-lg-2'>" . $jenis_kendaraan . "</div>
						</div>
						<div class='row'>
							<div class='col-lg-2'>Jarak(km):</div>
							<div class='col-lg-2'>" . $jarak . " km</div>
						</div>
						<div class='row'>
							<div class='col-lg-2'>Total:</div>
							<div class='col-lg-2'>Rp" . number_format($total, 0, ".", ".") . ",-</div>
						</div>
					</div>
				";
			}
			echo "</div>";
		}
	}
	?>
</body>

</html>