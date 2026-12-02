<?php   

require "../config.php";

$title = "Password - Rekamedis";

require "../asset/template/header.php";
require "../asset/template/navbar.php";
require "../asset/template/sidebar.php";


?>

    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 min-vh-100">
      <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Ganti Password</h1>
      </div>

      <form action="../user/proses-user.php" method="post">
        <div class="form-groub mb-3 col-6">
            <label for="oldPass" class="form-label"> Password Lama</label>
            <input type="password" name="oldPass" class="form-control" id="oldPass" placeholder="Password Lama" autocomplete="off" required>
        </div>
        <div class="form-groub mb-3 col-6">
            <label for="newPass" class="form-label"> Password Baru</label>
            <input type="password" name="newPass" class="form-control" id="newPass" placeholder="Password Baru" autocomplete="off" required>
        </div>
        <div class="form-groub mb-3 col-6">
            <label for="conPass" class="form-label"> Konfirmasi Password</label>
            <input type="password" name="conPass" class="form-control" id="conPass" placeholder="Masukan Password Baru" autocomplete="off" required>
        </div>
        <button type="reset" name="Batal" class="btn btn-outline-danger btn-sn"><i class="bi bi-x-lg align-top"></i> Reset </button>
        <button type="submit" name="Gantipassword" class="btn btn-outline-primary btn-sn"><i class="bi bi-save2 align-top"></i> Save</button>
      </form>

      


    </main>

    

<?php 

require "../asset/template/footer.php";

?>



<!-- FOOTER -->