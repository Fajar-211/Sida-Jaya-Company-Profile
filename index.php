<?php 
    require './adm/function.php';
    $tanahs = tampilkan("SELECT * FROM data WHERE tipe = 'tanah'");
    $bangunans = tampilkan("SELECT * FROM data WHERE tipe = 'tanahdanbangunan'");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./src/output.css">
    <title>SJM</title>
</head>
<body>
    <header class="relative">
        <div class="fixed top-0 container px-3 py-3 bg-white/50 backdrop-blur-md flex justify-end">
            <div id="tombol" class="w-11 text-teal-400 cursor-pointer rounded-full">
                <svg class="fill-current" role="img" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><title>Menu</title><path d="M12 0C5.372 0 0 5.372 0 12c0 6.626 5.372 12 12 12s12-5.372 12-12c0-6.626-5.372-12-12-12ZM9 17H7V7H9Zm8 0H11V15h6Zm0-4H11V11h6Zm0-4H11V7h6Z"/></svg>
            </div>
        </div>
        <div id="menu" class="bg-slate-200/50 fixed p-2 rounded-md right-4 hidden">
            <a href="" class="block p-2 my-2 bg-white rounded-lg text-slate-700 hover:bg-slate-700 hover:text-white transition text-sm">Tentang Kami</a>
            <a href="" class="block p-2 my-2 bg-white rounded-lg text-slate-700 hover:bg-slate-700 hover:text-white transition text-sm">Produk</a>
        </div>
    </header>
    <section class="mt-20 mb-10">
        <div class="container mx-auto px-5 sm:grid sm:grid-cols-2">
            <div>
                <h1 class="text-5xl font-bold tracking-wider">SJM</h1>
                <p>Land & <span class="text-teal-500">property</span> </p>
            </div>
            <div>
                <div class="my-4">
                    <h2 class="text-xl font-medium text-teal-400">Tentang Kami</h2>
                    <div class="w-3/4 pl-1">
                        <p class="text-sm leading-4 text-slate-600">Selamat datang di profil SJM Land & property, tentukan tanah dan bangunan anda di SJM Land & proprty dengan lokasi strategis dan harga terjangkau</p>
                    </div>
                </div>
                <div>
                    <a href="https://wa.me/6288215027585" class="px-4 py-2 rounded-xl bg-teal-500 hover:bg-teal-400 hover:text-slate-600 group text-white flex items-center justify-center w-[170px]"><span>Hubungi kami</span>
                        <div class="w-5 mx-2 text-white group-hover:text-slate-600">
                            <svg class="fill-current" role="img" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><title>WhatsApp</title><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>
    <section class="bg-slate-200 px-5">
        <div class="container pt-20 pb-4 mx-auto">
            <h2 class="text-xl font-semibold text-teal-400 text-center">Produk</h2>
            <h3 class="text-3xl font-semibold text-center text-slate-700 mb-3">Tanah</h3>
            <p class="text-sm text-center text-slate-600">Produk tanah kami sudah bersertifikat SHM</p>
            <div class="p-1.5 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                <?php foreach($tanahs as $tanah): ?>
                <div class="w-80 p-2 rounded-lg bg-white mx-auto">
                    <div class="bg-contain bg-center bg-no-repeat h-60 max-h-72" style="background-image: url(./gambar/<?php echo $tanah['gambar'] ?>);"></div>
                    <h4 class="mt-1.5 font-semibold text-xl text-slate-800"><?php echo $tanah['judul'] ?></h4>
                    <h5 class="text-sm mb-3 text-slate-400"><?php echo $tanah['lokasi'] ?></h5>
                    <p class="text-sm text-slate-700 text-justify"><?php echo $tanah['deskripsi'] ?></p>
                    <div class="my-2">
                        <a href="https://wa.me/6288215027585" class="px-4 py-2 rounded-xl bg-teal-500 hover:bg-teal-400 hover:text-slate-600 group text-white flex items-center justify-center max-w-max"><span class="text-sm">Hubungi kami</span>
                            <div class="w-3 mx-2 text-white group-hover:text-slate-600">
                                <svg class="fill-current" role="img" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><title>WhatsApp</title><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                            </div>
                        </a>
                    </div>
                </div>
                <?php endforeach ?>
            </div>
        </div>
    </section>
    <section class="bg-slate-500 px-5">
        <div class="container pt-20 pb-4 mx-auto">
            <h2 class="text-xl font-semibold text-teal-400 text-center">Produk</h2>
            <h3 class="text-3xl font-semibold text-center text-slate-200 mb-3">Tanah & Bangunan</h3>
            <p class="text-sm text-center text-slate-200">Produk tanah & bangunan kami sudah bersertifikat SHM</p>
            <div class="p-1.5 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                <?php foreach($bangunans as $bangunan): ?>
                <div class="w-80 p-2 rounded-lg bg-slate-300 mx-auto">
                    <div class="bg-contain bg-center bg-no-repeat h-60 max-h-72" style="background-image: url(./gambar/<?php echo $bangunan['gambar'] ?>);"></div>
                    <h4 class="mt-1.5 font-semibold text-xl text-slate-800"><?php echo $bangunan['judul'] ?></h4>
                    <h5 class="text-sm mb-3 text-slate-600"><?php echo $bangunan['lokasi'] ?></h5>
                    <p class="text-sm text-slate-700 text-justify"><?php echo $bangunan['deskripsi'] ?></p>
                    <div class="my-2">
                        <a href="https://wa.me/6288215027585" class="px-4 py-2 rounded-xl bg-teal-500 hover:bg-teal-400 hover:text-slate-600 group text-white flex items-center justify-center max-w-max"><span class="text-sm">Hubungi kami</span>
                            <div class="w-3 mx-2 text-white group-hover:text-slate-600">
                                <svg class="fill-current" role="img" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><title>WhatsApp</title><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                            </div>
                        </a>
                    </div>
                </div>
                <?php endforeach ?>
            </div>
        </div>
    </section>
    <footer class="pt-20 pb-5 bg-slate-800 px-5">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <span class="text-slate-400 block">Quick link</span>
                <a href="" class="text-sm text-slate-300 hover:text-teal-500 block">Tentang kami</a>
                <a href="" class="text-sm text-slate-300 hover:text-teal-500 block">Tanah</a>
                <a href="" class="text-sm text-slate-300 hover:text-teal-500 block">Tanah & bangunan</a>
            </div>
            <div>
                <span class="text-slate-400 block">Contact us</span>
                <a href="https://wa.me/6288215027585" class="text-sm text-slate-300">088215027585</a>
            </div>
        </div>
        <div class="flex justify-center mt-2">
            <span class="text-slate-900 text-sm">Created by Fajar Setiawan 2025</span>
        </div>
    </footer>
    <script>
        const btn = document.getElementById('tombol');
        const target = document.getElementById('menu');
        btn.addEventListener('click', function(){
            target.classList.toggle('hidden');
            
        });
    </script>
</body>
</html>