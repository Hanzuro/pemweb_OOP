<?php
include_once("c_programKerja.php");

$controller = new c_programKerja();

if (isset($_GET['add'])) {
    $nomorProgram = $_POST['nomorProgram'];
    $namaProgram = $_POST['namaProgram'];
    $suratKeterangan = $_POST['suratKeterangan'];
    $controller->insert($nomorProgram, $namaProgram, $suratKeterangan);
} elseif (isset($_GET['edit'])) {
    $num = $_GET['edit'];
    $nama = $_POST['namaProgram'];
    $surat = $_POST['suratKeterangan'];
    $controller->updateAction($num, $nama, $surat);
} elseif (isset($_GET['delete'])) {
    $nomor = $_GET['delete'];
    $controller->deleteAction($nomor);
} elseif (isset($_GET['login'])) {
    $post = $_POST;
 } else {
    $controller->invoke();
}
?>
