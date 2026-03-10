<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Iklim BMKG – Sumatera Utara</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
        #map { height: 400px; z-index: 1; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800">

    <nav class="bg-blue-800 text-white shadow-lg py-4 mb-8">
        <div class="max-w-6xl mx-auto px-6 flex justify-between items-center">
            <h1 class="text-xl font-bold tracking-tight">🌦️ Info Iklim Sumut</h1>
            <span class="text-sm bg-blue-700 px-3 py-1 rounded-full text-blue-100">Sistem Pendukung Keputusan Petani</span>
        </div>
    </nav>

    <div class="max-w-6xl mx-auto px-6 pb-12">
        @yield('content')
    </div>

    <footer class="text-center py-6 text-gray-500 text-sm border-t bg-white">
        &copy; {{ date('Y') }} Pengembangan Dashboard Iklim - BMKG Sumatera Utara
    </footer>

    @yield('scripts')
</body>
</html>
