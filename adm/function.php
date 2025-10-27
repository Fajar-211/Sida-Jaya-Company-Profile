<?php 
    $koneksi = mysqli_connect("localhost", "airm6592_sjm", "LBVDdDSh4tkQ", "airm6592_sjm");
    
    function tampilkan($perintah){
        global $koneksi;
        $result = mysqli_query($koneksi, $perintah);
        $rows = [];
        while($row = mysqli_fetch_assoc($result)){
            $rows[] = $row;
        }
        return $rows;
    }

    function tambah($data, $file){
        global $koneksi;
        $judul = htmlspecialchars($data['judul']);
        $lokasi = htmlspecialchars($data['lokasi']);
        $deskripsi = htmlspecialchars($data['deskripsi']);
        $tipe = htmlspecialchars($data['tipe']);
        $gambar = olahgambar($file);
        $perintah = "INSERT INTO data VALUES(
            '',
            '$judul',
            '$lokasi',
            '$deskripsi',
            '$tipe',
            '$gambar'
        )";
        mysqli_query($koneksi, $perintah);
        return mysqli_affected_rows($koneksi);
    }
    function olahgambar($file){
        $eror = $file['gambar']['error'];
        $nama = $file['gambar']['name'];
        $full_path = $file['gambar']['full_path'];
        $tipe = $file['gambar']['type'];
        $lokasi = $file['gambar']['tmp_name'];
        $ukuran = $file['gambar']['size'];
        if($eror == 0){
            $format_available = ['png', 'jpg', 'jpeg'];
            $format = explode(".", $nama);
            $format_user = strtolower(end($format));
            if(in_array($format_user, $format_available)){
                $baru = uniqid();
                $baru .= ".";
                $baru .= $format_user;
                move_uploaded_file($lokasi, "../gambar/" . $baru);
                return $baru;
            }else{
                echo "<script>alert('file bukan gambar');</script>";
                return 0;
            }
        }else{
            echo "<script>alert('gambar belum diupload');</script>";
            return 0;
        }
    }
    function hapus($id){
        global $koneksi;
        $perintah = "DELETE FROM data WHERE id = '$id'";
        mysqli_query($koneksi, $perintah);
        return mysqli_affected_rows($koneksi);
    }
?>