<?php 
    session_start();
    require 'function.php';
    if(!isset($_SESSION['login'])){
        header('Location: ../login.php');
        exit();
    }
    $id = $_GET['id'];
    if(hapus($id) > 0){
        echo "<script>alert('berhasil dihapus');</script>";
        header('Location: ./adm.php');
    }else{
        echo "<script>alert('berhasil gagal dihapus');</script>";
        header('Location: ./adm.php');
    }
?>