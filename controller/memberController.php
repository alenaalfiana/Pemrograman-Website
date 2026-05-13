<?php
session_start();
include_once '../koneksi.php';
include_once '../models/Member.php';

$obj = new Member();

$proses = $_POST['proses'] ?? '';

/* ================= LOGIN ================= */
if ($proses == 'login') {

    $uname = $_POST['username'];
    $password = $_POST['password'];

    $rs = $obj->cekLogin([$uname, $password]);

    if ($rs) {
        $_SESSION['MEMBER'] = $rs;
        header('Location: ../index.php?hal=home');
    } else {
        echo '<script>alert("Username/Password salah!");history.back();</script>';
    }

    exit;
}

/* ================= CRUD ================= */

$fullname = $_POST['fullname'] ?? '';
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';
$role     = $_POST['role'] ?? '';
$foto_lama = $_POST['foto_lama'] ?? '';
$tombol   = $_POST['proses'] ?? '';

$foto = $foto_lama;

// upload foto baru (kalau ada)
if (!empty($_FILES['foto']['name'])) {
    $namaFile = $_FILES['foto']['name'];
    $tmpFile  = $_FILES['foto']['tmp_name'];

    $ext = pathinfo($namaFile, PATHINFO_EXTENSION);
    $foto = uniqid() . '.' . $ext;

    move_uploaded_file($tmpFile, "../images/" . $foto);
}

switch ($tombol) {

    case 'simpan':
        $data = [$fullname, $username, $password, $role, $foto];
        $obj->simpan($data);
        break;

    case 'ubah':
        $id = $_POST['idx'] ?? '';

        if (!empty($id)) {

            // kalau password diisi
            if (!empty($password)) {
                $data = [$fullname, $username, $password, $role, $foto, $id];
                $obj->ubah($data, true);
            } else {
                $data = [$fullname, $username, $role, $foto, $id];
                $obj->ubah($data, false);
            }
        }
        break;

    case 'hapus':
        $obj->hapus($_POST['id']);
        break;
}

header("Location: ../index.php?hal=member_list");
exit;
