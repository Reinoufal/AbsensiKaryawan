<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PT MENARA PONDASI UTAMA - Absensi Karyawan</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gradient-to-br from-blue-50 to-blue-100 min-h-screen flex items-center justify-center font-sans">
    <div class="bg-white shadow-2xl rounded-2xl p-10 max-w-lg w-full text-center border border-blue-100">
        <div class="mb-8 flex flex-col items-center">
            <div class="w-20 h-20 mb-4 flex items-center justify-center bg-blue-100 rounded-full border-4 border-blue-200">
                <span class="text-3xl font-bold text-blue-600">MPU</span>
            </div>
            <h1 class="text-3xl font-extrabold text-blue-800 mb-2 tracking-wide">PT MENARA PONDASI UTAMA</h1>
            <h2 class="text-lg font-semibold text-gray-700 mb-2">Absensi Karyawan</h2>
            <p class="text-gray-500">Sistem absensi online untuk karyawan PT MENARA PONDASI UTAMA. Silakan login untuk melakukan absensi harian, melihat riwayat, dan rekap kehadiran Anda.</p>
        </div>
        <a href="{{ route('login') }}" class="inline-block w-full bg-blue-700 hover:bg-blue-800 text-white font-bold py-3 rounded-lg transition duration-150 text-lg shadow-md mb-2">Login Karyawan</a>
        <a href="{{ route('register') }}" class="inline-block w-full bg-gray-200 hover:bg-gray-300 text-blue-800 font-bold py-3 rounded-lg transition duration-150 text-lg mb-4 border border-blue-200">Register</a>
        <div class="mt-6 text-xs text-gray-400">&copy; {{ date('Y') }} PT MENARA PONDASI UTAMA</div>
    </div>
</body>
</html>
