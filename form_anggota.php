<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Anggota Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5 mb-5">
        <div class="row justify-content-center">
            <div class="col-md-7">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Form Registrasi Anggota</h4>
                    </div>
                    <div class="card-body">
                        <?php
                        $errors = [];
                        $is_valid = false;

                        // Ambil data dan keep value
                        $nama = $_POST['nama'] ?? '';
                        $email = $_POST['email'] ?? '';
                        $telepon = $_POST['telepon'] ?? '';
                        $alamat = $_POST['alamat'] ?? '';
                        $jk = $_POST['jk'] ?? '';
                        $tgl_lahir = $_POST['tgl_lahir'] ?? '';
                        $pekerjaan = $_POST['pekerjaan'] ?? '';

                        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                            // Validasi Nama
                            if (strlen($nama) < 3) $errors['nama'] = "Nama minimal 3 karakter";
                            
                            // Validasi Email
                            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = "Format email tidak valid";
                            
                            // Validasi Telepon (08xxxxxxxxxx 10-13 digit)
                            if (!preg_match("/^08[0-9]{8,11}$/", $telepon)) $errors['telepon'] = "Format: 08xxxxxxxxxx (10-13 digit)";
                            
                            // Validasi Alamat
                            if (strlen($alamat) < 10) $errors['alamat'] = "Alamat minimal 10 karakter";
                            
                            // Validasi Jenis Kelamin
                            if (empty($jk)) $errors['jk'] = "Pilih jenis kelamin";
                            
                            // Validasi Umur (Min 10 Tahun)
                            if (empty($tgl_lahir)) {
                                $errors['tgl_lahir'] = "Tanggal lahir wajib diisi";
                            } else {
                                $lahir = new DateTime($tgl_lahir);
                                $sekarang = new DateTime();
                                $umur = $sekarang->diff($lahir)->y;
                                if ($umur < 10) $errors['tgl_lahir'] = "Umur minimal 10 tahun (Umur Anda: $umur thn)";
                            }

                            // Validasi Pekerjaan
                            if (empty($pekerjaan)) $errors['pekerjaan'] = "Pilih pekerjaan";

                            if (empty($errors)) $is_valid = true;
                        }
                        ?>

                        <?php if ($is_valid): ?>
                            <div class="alert alert-success">Registrasi Berhasil!</div>
                            <div class="card bg-light mb-4">
                                <div class="card-body">
                                    <h6>Detail Anggota:</h6>
                                    <p>Nama: <?=$nama?><br>Email: <?=$email?><br>Telepon: <?=$telepon?><br>
                                    Umur: <?=$umur?> Tahun<br>Pekerjaan: <?=$pekerjaan?></p>
                                </div>
                            </div>
                        <?php endif; ?>

                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" name="nama" class="form-control <?=isset($errors['nama'])?'is-invalid':''?>" value="<?=$nama?>">
                                <div class="invalid-feedback"><?=$errors['nama']??''?></div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control <?=isset($errors['email'])?'is-invalid':''?>" value="<?=$email?>">
                                <div class="invalid-feedback"><?=$errors['email']??''?></div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Telepon</label>
                                <input type="text" name="telepon" class="form-control <?=isset($errors['telepon'])?'is-invalid':''?>" value="<?=$telepon?>" placeholder="081234567890">
                                <div class="invalid-feedback"><?=$errors['telepon']??''?></div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Alamat</label>
                                <textarea name="alamat" class="form-control <?=isset($errors['alamat'])?'is-invalid':''?>"><?=$alamat?></textarea>
                                <div class="invalid-feedback"><?=$errors['alamat']??''?></div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label d-block">Jenis Kelamin</label>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="jk" value="Laki-laki" <?=$jk=='Laki-laki'?'checked':''?>> Laki-laki
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="jk" value="Perempuan" <?=$jk=='Perempuan'?'checked':''?>> Perempuan
                                </div>
                                <small class="text-danger d-block"><?= $errors['jk'] ?? '' ?></small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Tanggal Lahir</label>
                                <input type="date" name="tgl_lahir" class="form-control <?=isset($errors['tgl_lahir'])?'is-invalid':''?>" value="<?=$tgl_lahir?>">
                                <div class="invalid-feedback"><?=$errors['tgl_lahir']??''?></div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Pekerjaan</label>
                                <select name="pekerjaan" class="form-select <?=isset($errors['pekerjaan'])?'is-invalid':''?>">
                                    <option value="">-- Pilih Pekerjaan --</option>
                                    <?php foreach(['Pelajar','Mahasiswa','Pegawai','Lainnya'] as $p): ?>
                                        <option value="<?=$p?>" <?=$pekerjaan==$p?'selected':''?>><?=$p?></option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="invalid-feedback"><?=$errors['pekerjaan']??''?></div>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">Daftar Sekarang</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>