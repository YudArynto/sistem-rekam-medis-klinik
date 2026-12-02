<?php   

require "../config.php";

// tambah pasien baru
if (isset($_POST["simpan"])) {
    $nama = trim(htmlspecialchars($_POST["nama"]));
    $tgllahir = $_POST["tgl_lahir"];
    $jenisKelamin = $_POST["jenis_kelamin"];
    $telepon = trim(htmlspecialchars($_POST["telepon"]));
    $alamat = trim(htmlspecialchars($_POST["alamat"]));
    $id = date('ymdhis');

    mysqli_query($koneksi,"INSERT INTO tbl_pasien VALUES ('$id','$nama','$tgllahir','$jenisKelamin','$telepon','$alamat')");

    echo"<script>

            alert('Pasien baru berhasil di registrasi !')
            window.location = 'tambah-pasien.php';
        
        </script>";
    return;
}
if (@$_GET["aksi"] == "hapus-pasien") {

    $id     = $_GET['id'];

    mysqli_query($koneksi,"DELETE FROM tbl_pasien WHERE id = '$id'");
    echo"<script>

            alert('User berhasil dihapus !')
            window.location = 'index.php';
        
        </script>";
    return;

}
// tambah pasien baru
if (isset($_POST["update"])) {
    $nama = trim(htmlspecialchars($_POST["nama"]));
    $tgllahir = $_POST["tgl_lahir"];
    $jenisKelamin = $_POST["jenis_kelamin"];
    $telepon = trim(htmlspecialchars($_POST["telepon"]));
    $alamat = trim(htmlspecialchars($_POST["alamat"]));
    $id = trim(htmlspecialchars($_POST["id"]));

    mysqli_query($koneksi,"UPDATE tbl_pasien SET 
                                        nama = '$nama',
                                        tgl_lahir = '$tgllahir',
                                        jenis_kelamin = '$jenisKelamin',
                                        telepon = '$telepon',
                                        alamat = '$alamat'
                                        WHERE id = '$id'");
    echo"<script>
            alert('Data pasien berhasil di update !')
            window.location = 'index.php';
        </script>";
    return;
}
if (@$_GET["aksi"] == "hapus-pasien") {

    $id     = $_GET['id'];

    mysqli_query($koneksi,"DELETE FROM tbl_pasien WHERE id = '$id'");
    echo"<script>

            alert('User berhasil dihapus !')
            window.location = 'index.php';
        
        </script>";
    return;

}
?>