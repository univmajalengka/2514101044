
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Pendaftaran Siswa Baru</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="container">
        <header>
            <h3>Formulir Pendaftaran Siswa Baru</h3>
            <p class="deskripsi">Silakan isi data diri dengan lengkap</p>
        </header>

        <form action="Proses-pendaftaran-2.php" method="POST">
            <fieldset>
                <p>
                    <label for="nama">Nama Lengkap</label>
                    <input type="text" id="nama" name="nama"
                    placeholder="Masukkan nama lengkap" required>
                </p>

                <p>
                    <label for="alamat">Alamat</label>
                    <textarea id="alamat" name="alamat"
                    placeholder="Masukkan alamat lengkap" required></textarea>
                </p>

                <div class="form-group">
                    <label>Jenis Kelamin</label>
                    <div class="radio-group">
                        <label>
                            <input type="radio" name="jenis_kelamin" value="laki-laki" required>
                            Laki-laki
                        </label>
                        <label>
                            <input type="radio" name="jenis_kelamin" value="perempuan">
                            Perempuan
                        </label>
                    </div>
                </div>

                <p>
                    <label for="agama">Agama</label>
                    <select id="agama" name="agama" required>
                        <option value="">-- Pilih Agama --</option>
                        <option value="Islam">Islam</option>
                        <option value="Kristen">Kristen</option>
                        <option value="Hindu">Hindu</option>
                        <option value="Budha">Budha</option>
                        <option value="Atheis">Atheis</option>
                    </select>
                </p>

                <p>
                    <label for="sekolah_asal">Sekolah Asal</label>
                    <input type="text" id="sekolah_asal" name="sekolah_asal"
                    placeholder="Masukkan nama sekolah" required>
                </p>

                <p>
                    <input type="submit" value="Daftar Sekarang" name="daftar">
                </p>
            </fieldset>
        </form>
    </div>

</body>
</html>
