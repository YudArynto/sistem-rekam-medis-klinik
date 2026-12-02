<?php   

require "../../config.php";

$title = "Edit User - Rekamedis";

require "../../asset/template/header.php";
require "../../asset/template/navbar.php";
require "../../asset/template/sidebar.php";

$id = $_GET['id'];


$queryUser = mysqli_query($koneksi,"SELECT * FROM tabel_user WHERE user_id = $id");
$user = mysqli_fetch_assoc( $queryUser );


?>

    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 min-vh-100">
      <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Edit baru</h1>
        <a href="<?= $main_url ?>asset/user" class="text-decoration-none"><button type="submit" class="btn btn-primary">Kembali</button></a>
      </div>

      <form action="proses-user.php" method="post" enctype="multipart/form-data">
        <div class="row">
            <div class="col-lg-4 mb-4 text-center">
                <div class="px-4 mb-4">
                  <input type="hidden" name="gbrLama" value="<?= $user['gambar']?>">
                    <img src="<?= $main_url ?>asset/gambar/<?= $user['gambar']?>" alt="user" class="img-thumbnail mb-3 rounded-circle tampil" width="120px">
                    <input type="file" class="form-control form-control-sm" name="gambar" onchange="imgView()" id="gambar" >
                    <span class="text-sm">Tipe file gambar JPG | PNG | GIF </span><br>
                    <span class="text-sm">Width = Height</span>
                </div>
            <button type="submit" name="update" class="btn btn-outline-primary btn-sn"><i class="bi bi-save2 align-top"></i> Update</button>
            </div>
        <div class="col-lg-8">
            <div class="form-group mb-3">
                <input type="hidden" name="id" value="<?= $user['user_id']?>">
                <input type="hidden" name="usernameLama" value="<?= $user['username']?>">
                <label for="username" class="form-label"> Username</label>
                <input type="text" name="username" class="form-control" id="username" placeholder="Masukan Username" value="<?= $user['username']?>"  autocomplete="off" required>
            </div>
                <div class="form-group mb-3">
                <label for="fullname" class="form-label"> Fullname</label>
                <input type="text" name="fullname" class="form-control" id="fullname" placeholder="Masukan Fullname" value="<?= $user['fullname']?>" required>
            </div>
            <div class="form-group mb-3">
                <label for="password" class="form-label"> Password</label>
                <input type="password" name="password" class="form-control" id="password" placeholder="Masukan Password Baru" value="<?= $user['password']?>" required>
            </div>
            <!-- <div class="form-group mb-3">
                <label for="password2" class="form-label"> Konfirmasi Password</label>
                <input type="password2" name="password2" class="form-control" id="password2" placeholder="Konfirmasi Password Baru" value="<?= $user['password']?>" required>
            </div> -->
            <div class="form-group mb-3">

                <label for="jabatan" class="form-label"> Jabatan</label>
                <select name="jabatan" id="jabatan" class="form-select" required>
                    <option value="">-- Pilih Jabatan --</option>
                    <option value="1" <?= $user['jabatan'] == 1 ? 'selected' : '' ?>> Administrator </option>
                    <option value="2" <?= $user['jabatan'] == 2 ? 'selected' : '' ?>> Petugas </option>
                    <option value="3" <?= $user['jabatan'] == 3 ? 'selected' : '' ?>> Dokter </option>
                </select>
            </div>
                <div class="form-group mb-3">
                <label for="alamat" class="form-label"> Alamat</label>
                <textarea name="alamat" id="alamat" cols="" rows="3" class="form-control" placeholder="Masukan Alamat User"><?= $user['alamat']?></textarea>
            </div>
        </div>
            
    </div>
    </form>

    </main>

    <script>
      function imgView() {
        let gambar = document.getElementById('gambar');
        let tampil = document.querySelector('.tampil');

        let fileReader = new FileReader ();
        fileReader.readAsDataURL(gambar.files[0]);

        fileReader.addEventListener('load', (e) =>{
          tampil.src = e.target.result;
        })
      }
    


    </script>

<?php 

require "../../asset/template/footer.php";

?>



<!-- FOOTER -->