<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tailwind CSS Test</title>

    @vite('resources/css/app.css')

</head>
<body class="bg-gray-100 p-8">

    <div class="max-w-md mx-auto bg-white rounded-xl shadow-lg overflow-hidden md:max-w-2xl">
      <div class="md:flex">
        <div class="md:shrink-0">
          <img class="h-48 w-full object-cover md:h-full md:w-48" src="https://images.unsplash.com/photo-1556740738-b6e632ca1812?q=80&w=1858&auto=format&fit=crop" alt="Tailwind test image">
        </div>
        <div class="p-8">
          <div class="uppercase tracking-wide text-sm text-indigo-500 font-semibold">Test Tailwind Berhasil! 🎉</div>
          <p class="mt-2 text-gray-500">Jika Anda melihat kotak ini dengan bayangan (shadow) dan tulisan berwarna biru, maka Tailwind CSS sudah berfungsi dengan benar.</p>
        </div>
      </div>
    </div>
    
    <div class="mt-8 text-center">
        <h1 class="text-4xl font-extrabold text-green-600 animate-pulse">
            Berhasil!
        </h1>
        <p class="text-gray-600">Semua masalah sudah teratasi. Anda bisa mulai membangun proyek Anda.</p>
    </div>

</body>
</html>