<?php   

require "../config.php";

$title = "Edit Pasien - Rekamedis";

require "../asset/template/header.php";
require "../asset/template/navbar.php";
require "../asset/template/sidebar.php";

$id = $_GET['id'];

$queryPasien = mysqli_query($koneksi, "SELECT * FROM tbl_pasien WHERE id = '$id' ");

$pasien = mysqli_fetch_assoc( $queryPasien );

?>

    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 min-vh-100">
      <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2"> Edit Pasien</h1>
        <a href="<?= $main_url ?>pasien" class="text-decoration-none"><button type="submit" class="btn btn-primary">Kembali</button></a>
      </div>
      <form action="proses-pasien.php" method="post">
        <div class="row">
            <div class="col-lg-8">
                <input type="hidden" name="id" value="<?= $pasien['id']?>">
                <div class="form-groub mb-3">
                    <label for="nama" class="form-label"> Nama </label>
                    <input type="text" name="nama" class="form-control" id="nama" placeholder="Nama Pasien" value="<?= $pasien['nama']?>" required>
                </div>
                <div class="form-groub mb-3">
                    <label for="tgl_lahir" class="form-label"> Tanggal Lahir </label>
                    <input type="date" name="tgl_lahir" class="form-control" id="tgl_lahir"  value="<?= $pasien['tgl_lahir']?>" required>
                </div>
                    <div class="form-groub mb-3">
                    <label for="jenis_kelamin" class="form-label"> Jenis Kelamin </label>
                    <div></div>
                        <div class="form-check-inline">
                        <input class="form-check-input" type="radio" name="jenis_kelamin" id="jenis_kelamin" value="P" required <?= ($pasien ['jenis_kelamin'] == 'P') ? 'checked' : '';?>>
                            <label class="form-check-label" for="flexRadioDefault1">
                                Pria
                            </label>
                        </div>
                        <div class="form-check-inline">
                        <input class="form-check-input" type="radio" name="jenis_kelamin" id="jenis_kelamin" value="W" <?= ($pasien ['jenis_kelamin'] == 'W') ? 'checked' : '';?>>
                            <label class="form-check-label" for="flexRadioDefault2">
                                Wanita
                            </label>
                        </div>
                    </div>
                    <div class="form-groub mb-3">
                        <label for="telepon" class="form-label">Telepon/Hp </label>
                        <input type="tel" name="telepon" class="form-control" id="telepon" placeholder="Telepon pasien" pattern="[0-9]{8,}" title="min 8 angka" class="form-control" id="telepon" value="<?= $pasien['telepon']?>" required>
                    </div>
                    <div class="form-groub mb-3">
                        <label for="alamat" class="form-label">Alamat </label>
                        <textarea name="alamat" id="alamat" cols="" rows="" class="form-control" placeholder="Alamat Pasien" required><?= $pasien['alamat']?></textarea>
                    </div>
                    
                    <button type="submit" name="update" class="btn btn-outline-primary btn-sn"><i class="bi bi-save2 align-top"></i> Update</button>
            </div>
                
            </div>
        </div>
      </form>

      
    </main>


<?php 

require "../asset/template/footer.php";

?>



<!-- FOOTER -->