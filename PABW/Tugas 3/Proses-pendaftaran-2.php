
<?php
include("koneksi.php");

$status = "gagal";
$pesan = "Pendaftaran tidak dapat diproses.";

if (isset($_POST['daftar'])) {
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $agama = $_POST['agama'];
    $sekolah_asal = $_POST['sekolah_asal'];

    $query = "INSERT INTO calon_siswa
              (nama, alamat, jenis_kelamin, agama, sekolah_asal)
              VALUES (?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($db, $query);

    if ($stmt) {
        mysqli_stmt_bind_param(
            $stmt,
            "sssss",
            $nama,
            $alamat,
            $jenis_kelamin,
            $agama,
            $sekolah_asal
        );

        if (mysqli_stmt_execute($stmt)) {
            $status = "berhasil";
            $pesan = "Data pendaftaran kamu berhasil disimpan.";
        } else {
            $pesan = "Maaf, pendaftaran gagal disimpan. Silakan coba lagi.";
        }

        mysqli_stmt_close($stmt);
    } else {
        $pesan = "Terjadi kesalahan pada sistem. Silakan coba lagi.";
    }
} else {
    $pesan = "Silakan isi formulir pendaftaran terlebih dahulu.";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Pendaftaran</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #eef3ed;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .card {
            background: white;
            width: 100%;
            max-width: 450px;
            padding: 40px 30px;
            border-radius: 18px;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        }

        .icon {
            width: 75px;
            height: 75px;
            margin: 0 auto 22px;
            border-radius: 50%;
            background: #e4eee3;
            color: #66866a;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 40px;
        }

        .gagal {
            background: #f8e8e5;
            color: #b45c50;
        }

        h2 {
            color: #526b55;
            font-size: 24px;
            margin-bottom: 12px;
        }

        .pesan {
            color: #829083;
            font-size: 15px;
            line-height: 1.6;
            margin-bottom: 28px;
        }

        .tombol {
            display: inline-block;
            width: 100%;
            padding: 14px;
            background: #718b72;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            transition: 0.3s;
        }

        .tombol:hover {
            background: #5d755e;
        }

        .footer {
            margin-top: 22px;
            color: #a0aaa0;
            font-size: 12px;
        }
    </style>
</head>
<body>

    <div class="card">

        <?php if ($status == "berhasil") { ?>

            <div class="icon">✓</div>
            <h2>Pendaftaran Berhasil!</h2>

        <?php } else { ?>

            <div class="icon gagal">!</div>
            <h2>Pendaftaran Gagal</h2>

        <?php } ?>

        <p class="pesan">
            <?php echo htmlspecialchars($pesan); ?>
        </p>

        <a href="Form-daftar.php" class="tombol">
            Kembali ke Formulir
        </a>

        <p class="footer">
            Formulir Pendaftaran Siswa Baru
        </p>

    </div>

</body>
</html>
