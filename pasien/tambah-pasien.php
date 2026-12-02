<?php   

require "../config.php";

$title = "Tambah Pasien - Rekamedis";

require "../asset/template/header.php";
require "../asset/template/navbar.php";
require "../asset/template/sidebar.php";


?>

    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 min-vh-100">
      <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Pasien baru</h1>
        <a href="<?= $main_url ?>pasien" class="text-decoration-none"><button type="submit" class="btn btn-primary">Kembali</button></a>
      </div>
      <form action="proses-pasien.php" method="post">
        <div class="row">
            <div class="col-lg-8">
                <div class="form-groub mb-3">
                    <label for="nama" class="form-label"> Nama </label>
                    <input type="text" name="nama" class="form-control" id="nama" placeholder="Nama Pasien" required>
                </div>
                <div class="form-groub mb-3">
                    <label for="tgl_lahir" class="form-label"> Tanggal Lahir </label>
                    <input type="date" name="tgl_lahir" class="form-control" id="tgl_lahir" required>
                </div>
                    <div class="form-groub mb-3">
                    <label for="jenis_kelamin" class="form-label"> Jenis Kelamin </label>
                    <div></div>
                        <div class="form-check-inline">
                        <input class="form-check-input" type="radio" name="jenis_kelamin" id="jenis_kelamin" value="P" required>
                            <label class="form-check-label" for="flexRadioDefault1">
                                Pria
                            </label>
                        </div>
                        <div class="form-check-inline">
                        <input class="form-check-input" type="radio" name="jenis_kelamin" id="jenis_kelamin" value="W">
                            <label class="form-check-label" for="flexRadioDefault2">
                                Wanita
                            </label>
                        </div>
                    </div>
                    <div class="form-groub mb-3">
                        <label for="telepon" class="form-label">Telepon/Hp </label>
                        <input type="tel" name="telepon" class="form-control" id="telepon" placeholder="Telepon pasien" pattern="[0-9]{8,}" title="min 8 angka" required>
                    </div>
                    <div class="form-groub mb-3">
                        <label for="alamat" class="form-label">Alamat </label>
                        <textarea name="alamat" id="alamat" cols="" rows="" class="form-control" placeholder="Alamat Pasien" required></textarea>
                    </div>
                    <button type="reset" name="Batal" class="btn btn-outline-danger btn-sn"><i class="bi bi-x-lg align-top"></i> Reset</button>
                    <button type="submit" name="simpan" class="btn btn-outline-primary btn-sn"><i class="bi bi-save2 align-top"></i> Save</button>
            </div>
                
            </div>
        </div>
      </form>

      
    </main>


<?php 

require "../asset/template/footer.php";

?>



<!-- FOOTER -->