<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Gudang</title>
    @vite('resources/css/app.css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
     <link rel="stylesheet" href="{{ asset('css/sidebar.css') }}" >
</head>
<body class="flex bg-[#1C2F59]">

    <!-- Sidebar -->
    <aside class="w-64 bg-[#A4ACBD] text-black min-h-screen flex flex-col justify-between">
        <div class="p-4 text-xl font-bold">
            PT. SUM - GLOBAL INDONESIA
        </div>
        <nav class="mt-5">
            <a href="/dashboard" class="block py-2 px-4 hover:bg-gray-700">
                <i class="fas fa-chart-line icon-sidebar"></i></i>Dashboard</a>
            <a href="#" class="block py-2 px-4 hover:bg-gray-700">
                <i class="fas fa-box icon-sidebar"></i>Penerimaan Barang</a>
            <a href="#" class="block py-2 px-4 hover:bg-gray-700">
                <i class="fas fa-cogs icon-sidebar"></i>Production Request</a>

            <div class="mt-4 font-semibold text-black px-4">
                 <i class="fas fa-bars icon-sidebar"></i>Master Data</div>
            <a href="#" class="block py-2 px-4 hover:bg-gray-700">Data Produk</a>
            <a href="#" class="block py-2 px-4 hover:bg-gray-700">Supplier</a>
            <a href="#" class="block py-2 px-4 hover:bg-gray-700">Customer</a>
            <a href="#" class="block py-2 px-4 hover:bg-gray-700">Lokasi Penyimpanan</a>
            <a href="#" class="block py-2 px-4 hover:bg-gray-700">Inventory</a>
        </nav>
        <div class="sidebar-footer">
            <a href="#" class="block py-2 px-4 hover:bg-gray-700">
                <i class="fas fa-cog icon-sidebar"></i>Settings
            </a>
            <div class="user-profile mt-4 p-4 flex items-center gap-3">
                <img src="{{ asset('images/aris.jpg') }}" alt="Profile Picture" class="w-10 h-10 rounded-full">
             <div class="flex-grow">
                <p class="font-semibold text-black">Deyuna Rusmiland</p>
                <p class="text-xs text-orange-400">deyuna@gmail.com</p>
             </div>
                <a href="#" class="text-black-400 hover:text-white">
                <i class="fas fa-sign-out-alt fa-fw"></i>
                </a>
            </div>
        </div>
        
    </aside>
    
    <!-- Main Content -->
    <main class="flex-1 p-6">
        @yield('content')
    </main>
</body>
</html>
