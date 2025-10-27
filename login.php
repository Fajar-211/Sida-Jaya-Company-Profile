<?php 
    session_start();
    if(isset($_POST['masuk'])){
        if($_POST['username'] == "kipascosmos445" && $_POST['pwd'] == "fanteus000"){
            $_SESSION['login'] = "true";
            header('Location: ./adm/adm.php');
            exit();
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./src/output.css">
    <title>Login</title>
</head>
<body class="flex h-screen items-center justify-center">
    <div class="p-4 bg-white/50 w-80 rounded-lg shadow-lg">
        <h1 class="text-center text-slate-400 text-2xl font-medium mb-2">Login</h1>
        <form action="" method="POST">
            <div>
                <label for="" class="block text-sm mb-1.5 text-slate-700">Username</label>
                <input type="text" name="username" id="" placeholder="username" class="block outline-0 px-4 py-1 rounded-lg ring-1 text-sm italic w-3/4 focus:not-italic focus:ring-emerald-400">
            </div>
            <div class="mt-2">
                <label for="" class="block text-sm mb-1.5 text-slate-700">Password</label>
                <input type="password" name="pwd" id=""  placeholder="password" class="block outline-0 px-4 py-1 rounded-lg ring-1 text-sm italic w-3/4 focus:not-italic focus:ring-emerald-400">
            </div>
            <div class="p-3 mt-2 flex justify-center">
                <button type="submit" name="masuk" class="px-4 py-1 rounded-lg bg-emerald-300 hover:bg-emerald-500 active:ring-1 active:ring-emerald-200 text-white">Masuk</button>
            </div>
        </form>
    </div>
</body>
</html>