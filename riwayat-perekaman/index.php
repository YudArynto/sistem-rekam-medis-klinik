<?php   

require "../config.php";

$title = "Riwayat Perekaman - Rekamedis";

require "../asset/template/header.php";
require "../asset/template/navbar.php";
require "../asset/template/sidebar.php";

?>

    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 min-vh-100">
      <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Laporan Rekam Medis Pasien</h1>
      </div>

      <table class="table table-responsive table-hover" id="myTable">
        <thead>
            <tr>
                <th>No</th>
                <th>ID Pasien</th>
                <th>Nama</th>
                <th>Umur</th>
                <th>Jenis Kelamin</th>
                <th>Telepon</th>
                <th>Alamat</th>
                <th>Aksi</th>

            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $queryPasien = mysqli_query($koneksi,"SELECT * FROM tbl_pasien");
            while ($pasien = mysqli_fetch_assoc($queryPasien)) {?>

            <tr>
                <td><?= $no++; ?></td>
                <td><?= $pasien['id']?></td>
                <td><?= $pasien['nama']?></td>
                <td><?=htgUmur($pasien['tgl_lahir'])?></td>
                <td>
                    <?php 
                    if ($pasien['jenis_kelamin'] == 'P'){
                        echo 'Pria';

                    } else {
                        echo 'Wanita';
                    }
                    ?>
                </td>
                <td><?= $pasien['telepon']?></td>
                <td><?= $pasien['alamat']?></td>
                <td class="col-1">
                  <a href="laporan.php?id=<?= $pasien['id'] ?>" class= "btn btn-sm btn-outline-primary" title="cetak pdf" target="_blank"><i class="bi bi-printer align-top"></i></a>            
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