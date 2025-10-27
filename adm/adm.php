<?php
    session_start();
    require 'function.php';
    if(!isset($_SESSION['login'])){
        header('Location: ../login.php');
        exit();
    }
    $datas = tampilkan("SELECT * FROM data");
    if(isset($_POST['tambah'])){
        if(tambah($_POST, $_FILES) > 0){
            echo "<script>alert('berhasil tambah data');</script>";
            header('Location: ./adm.php');
        }else{
            echo "<script>alert('Gagal menambah data');</script>";
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../src/output.css">
    <title>Administrator</title>
</head>
<body>
    <section class="p-5">
        <div class="flex justify-between">
            <h1 class="text-3xl font-medium text-slate-800 inline-block">Inventory</h1>
            <a href="./out.php" class="inline-block py-1 px-3 bg-pink-300 hover:bg-pink-400 rounded-lg text-white">Keluar</a>
        </div>
        <div id="tombol_add" class="inline-block px-4 py-1 bg-emerald-300 hover:bg-emerald-500 cursor-pointer rounded-lg text-white mt-5 mb-2">Tambah inventory</div>
        <div id="add" class="p-3 max-w-max rounded-lg shadow-lg hidden">
            <form action="" method="POST" enctype="multipart/form-data">
                <div class="">
                    <label for="" class="block text-slate-700 my-1.5">Judul</label>
                    <input type="text" name="judul" id="" placeholder="Judul" class="outline-0 px-4 py-1 ring-1 rounded-lg ring-slate-200 text-sm w-full">
                </div>
                <div class="">
                    <label for="" class="block text-slate-700 my-1.5">Lokasi</label>
                    <input type="text" name="lokasi" id="" placeholder="Lokasi" class="outline-0 px-4 py-1 ring-1 rounded-lg ring-slate-200 text-sm w-full">
                </div>
                <div class="">
                    <label for="" class="block text-slate-700 my-1.5">Deskripsi</label>
                    <input type="text" name="deskripsi" id="" placeholder="Deskripsi" class="outline-0 px-4 py-1 ring-1 rounded-lg ring-slate-200 text-sm w-full">
                </div>
                <div>
                    <label for="tipe" class="block text-slate-700 my-1.5">Kategori</label>
                    <select name="tipe" id="tipe" class="outline-1 outline-slate-300 text-sm">
                        <option value="tanah">Tanah</option>
                        <option value="tanahdanbangunan">Tanah & Bangunan</option>
                    </select>
                </div>
                <div class="">
                    <label for="" class="block text-slate-700 my-1.5">Gambar</label>
                    <input type="file" name="gambar" id="" class="ring-1 px-4 py-1 rounded-lg ring-slate-200">
                </div>
                <div class="my-4 flex justify-center">
                    <button type="submit" name="tambah" class="px-5 py-1.5 bg-emerald-300 hover:bg-emerald-500 text-white rounded-full">Tambah</button>
                </div>
            </form>
        </div>
    </section>
    <section class="p-3 mb-4">
        <h2 class="font-medium text-slate-400 mb-5">Available</h2>
        <div class="flex flex-wrap gap-3 justify-center">
            <?php foreach($datas as $data): ?>
            <div class="w-72 p-4 rounded-lg shadow-xl sm:max-w-96">
                <div class="bg-pink-200 rounded-lg"><div class="h-60 bg-contain bg-no-repeat bg-center" style="background-image: url(../gambar/<?php echo $data['gambar'] ?>);"></div></div>
                <h3 class="text-xl my-1.5 text-slate-800"><?php echo $data['judul'] ?></h3>
                <h4 class="text-sm text-slate-400 mb-2.5"><?php echo $data['lokasi'] ?></h4>
                <p class="mb-1.5 text-sm text-slate-800"><?php echo $data['deskripsi'] ?></p>
                <div>
                    <a href="../adm/hapus.php?id=<?php echo $data['id'] ?>" class="px-5 py-1 rounded-lg bg-pink-300 hover:bg-pink-400 text-white inline-block">Hapus</a>
                </div>
            </div>
            <?php endforeach ?>
        </div>
    </section>
    <script src="../js/script.js"></script>
</body>
</html>