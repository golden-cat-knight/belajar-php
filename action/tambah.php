<?php
include '../config/koneksi.php';
session_start();

$msg = "";
if(isset($_POST['simpan'])){
    $username = $_POST['username'];
    try{
        $sql = "INSERT INTO admin (username) VALUES ('$username')";
        if($db->query($sql)){
            $_SESSION['username'] = $username;
            $msg = "berhasil";
        } else {
            $msg = "gagal";
        }
    } catch(mysqli_exception $e){
        $msg = $e;
        $_SESSION['username'] = 'gagal njir';
    }
    $db->close();

    header('location: ../index.php');
    exit;
}
?>