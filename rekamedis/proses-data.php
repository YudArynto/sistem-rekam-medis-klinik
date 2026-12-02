<?php   

require "../config.php";

// tambah data rekamedis
if (isset($_POST["simpan"])) {
   $no_rm = $_POST['no_rm'];
   $tgl = $_POST['tgl'];
   $idpasien = $_POST['id'];
   $keluhan = trim(htmlspecialchars($_POST['keluhan']));
   $dokter = $_POST['dokter'];
   $diagnosa = trim(htmlspecialchars($_POST['diagnosa']));
   $obat = trim(htmlspecialchars($_POST['obat']));

    mysqli_query($koneksi,"INSERT INTO tbl_rekamedis VALUES ('$no_rm','$tgl','$idpasien','$keluhan',$dokter, '$diagnosa', '$obat')");
    header("location: tambah-data.php?msg=added");
    return;
}

// hapus data
if (@$_GET["aksi"] == "hapus-data") {

    $id     = $_GET['id'];

    mysqli_query($koneksi,"DELETE FROM tbl_rekamedis WHERE no_rm = '$id'");
    header("location: index.php?msg=deleted");
    return;

}
// update obat
if (isset($_POST["update"])) {
    $nama = trim(htmlspecialchars($_POST["nama"]));
    $kegunaan= trim(htmlspecialchars($_POST["kegunaan"]));
    $id = trim(htmlspecialchars($_POST["id"]));

    mysqli_query($koneksi,"UPDATE tbl_obat SET nama = '$nama' , kegunaan = '$kegunaan' WHERE id = $id ");
    header("location: index.php?msg=updated");
    return;
}
?>