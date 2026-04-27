<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Login - Toko Vi'sYum</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-orange-100 flex items-center justify-center h-screen">
    <div class="bg-white p-8 rounded-lg shadow-xl w-96 text-center">
        <h2 class="text-2xl font-bold text-orange-600 mb-6">
            Selamat Datang di Toko Vi'sYum</h2>
        <form action="{{ route('proses.login')}}" method="POST">
            @csrf
            <input type="text" name="username" placeholder="Masukkan Nama Anda"
                    class="w-full p-3 border border-orange-300 rounded mb-4 focus:outline-none focus:ring-2 focus:ring-orange-500" required>
            <button type="submit" class="w-full bg-orange-500 text-white py-3 rounded-lg font-bold hover:bg-orange-600 transition">
                Masuk Ke toko
            </button>
        </form>
    </div>
</body>
</html>