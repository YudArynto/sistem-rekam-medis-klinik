<?php   

require "../config.php";

$title = "Obat - Rekamedis";

require "../asset/template/header.php";
require "../asset/template/navbar.php";
require "../asset/template/sidebar.php";

if (isset($_GET['msg'])) {
    $msg = $_GET['msg'];
} else {
    $msg = '';
}

$alert  = "";
    if ($msg == 'deleted'){
        $alert ='<div class="alert alert-danger alert-dismissible fade show deleted" role="alert">
                    <strong ><i class="bi bi-bag-check-fill align-top"></i>Hapus data obat berhasil!</strong> 
                </div>';
    }
    if ($msg == 'updated'){
        $alert ='<div class="alert alert-success alert-dismissible fade show updated" role="alert">
                    <strong ><i class="bi bi-bag-check-fill align-top"></i>Hapus data obat berhasil!</strong> 
                </div>';
    }

?>

    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 min-vh-100">
      <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Data Obat</h1>
      </div>
      <?php
      if ($msg != 0) {
        echo $alert;
      }

      ?>
      <a href="<?= $main_url ?>obat/tambah-obat.php" class="btn btn-outline-secondary 
      btn-sm mb-3" title="Tambah obat baru"><i class="bi bi-person-plus align-top"></i> Obat baru</a>

      <table class="table table-responsive table-hover" id="myTable">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Obat</th>
                <th>Kegunaan</th>
                <th>Aksi</th>

            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $queryObat = mysqli_query($koneksi,"SELECT * FROM tbl_obat");
            while ($obat = mysqli_fetch_assoc($queryObat)) {?>

            <tr>
                <td><?= $no++; ?></td>
                <td><?= $obat['nama']?></td>
                <td><?= $obat['kegunaan']?></td>
                <td>
                  <a href="edit-obat.php?id=<?= $obat['id']?>" class= "btn btn-sm btn-outline-warning" title="edit obat"> <i class="bi bi-pen align-top"></i></a>
                  <a href="proses-obat.php?id=<?= $obat ['id']?>&aksi=hapus-obat" onclick="return confirm ('Anda yakin mau menghapus pasein ini?') " class= "btn btn-sm btn-outline-danger" title="hapus obat"> <i class="bi bi-trash align-top"></i></a>                  
                </td>

            </tr>

            <?php   } ?>
        </tbody>



      </table>

    


    </main>

    <script>
        window.setTimeout (function(){
            $('.updated').fadeOut();

        },3000)
    </script>
    <script>
         window.setTimeout (function(){
            $('.deleted').fadeOut();

        },3000)

    </script>
    

<?php 

require "../asset/template/footer.php";

?>



<!-- FOOTER -->