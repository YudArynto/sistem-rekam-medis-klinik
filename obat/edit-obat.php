<?php   

require "../config.php";

$title = "Edit Obat - Rekamedis";

require "../asset/template/header.php";
require "../asset/template/navbar.php";
require "../asset/template/sidebar.php";

$id = $_GET['id'];

$queryObat= mysqli_query($koneksi, "SELECT * FROM tbl_obat WHERE id = $id ");

$obat = mysqli_fetch_assoc( $queryObat );

?>

    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 min-vh-100">
      <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Edit baru</h1>
        <a href="<?= $main_url ?>obat" class="text-decoration-none"><button type="submit" class="btn btn-primary">Kembali</button></a>
      </div>
      <form action="proses-obat.php" method="post">
        <div class="row">
            <div class="col-lg-8">
                <input type="hidden" name="id" value="<?= $obat['id'] ?>">
                <div class="form-groub mb-3">
                    <label for="nama" class="form-label"> Nama </label>
                    <input type="text" name="nama" class="form-control" id="nama" placeholder="Nama Obat" value="<?= $obat['nama'] ?>" required>
                </div>
                    <div class="form-groub mb-3">
                        <label for="kegunaan" class="form-label">Kegunaan </label>
                        <textarea name="kegunaan" id="kegunaan" cols="" rows="" class="form-control" placeholder="Kegunaan obat" required><?= $obat['kegunaan'] ?></textarea>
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