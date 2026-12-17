<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 - Akses Ditolak</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
    <div class="max-w-md mx-auto text-center">
        <div class="mb-8">
            <i class="fas fa-ban text-6xl text-red-500 mb-4"></i>
            <h1 class="text-6xl font-bold text-gray-800 mb-4">403</h1>
            <h2 class="text-2xl font-semibold text-gray-700 mb-4">Akses Ditolak</h2>
            <p class="text-gray-600 mb-8">
                Maaf, Anda tidak memiliki izin untuk mengakses halaman ini. 
                Silakan hubungi administrator jika Anda yakin ini adalah kesalahan.
            </p>
        </div>
        
        <div class="space-y-4">
            <a href="{{ url('/') }}" 
               class="inline-block bg-blue-500 hover:bg-blue-600 text-white font-semibold py-3 px-6 rounded-lg transition duration-300">
                <i class="fas fa-home mr-2"></i>
                Kembali ke Beranda
            </a>
            
            @auth
                <div class="mt-4">
                    <a href="{{ route('dashboard') }}" 
                       class="inline-block bg-gray-500 hover:bg-gray-600 text-white font-semibold py-2 px-4 rounded transition duration-300">
                        <i class="fas fa-tachometer-alt mr-2"></i>        
                Dashboard
                    </a>
                </div>
            @else
                <div class="mt-4">
                    <a href="{{ route('login') }}" 
                       class="inline-block bg-green-500 hover:bg-green-600 text-white font-semibold py-2 px-4 rounded transition duration-300">
                        <i class="fas fa-sign-in-alt mr-2"></i>
                        Login
                    </a>
                </div>
            @endauth
        </div>
        
        <div class="mt-8 p-4 bg-blue-50 rounded-lg">
            <p class="text-sm text-blue-700">
                <i class="fas fa-info-circle mr-2"></i>
                Jika Anda yakin memiliki akses, silakan login ulang atau hubungi administrator.
            </p>
        </div>
    </div>
</body>
</html>