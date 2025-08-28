@extends('layouts.app')

@section('content')
    <h1 class="text-3xl font-bold mb-6">Dashboard</h1>
    <head><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
       
    </head>

    <!-- Banner -->
    <div class="bg-[#DFDFDF] text-black p-4 rounded-2xl flex items-center gap-4 mb-6">
        <img src="{{ asset('images\market.png') }}" alt="Dashboard Banner" class="w-32 rounded-lg">
        <div>
            <h2 class="text-xl font-semibold">Selamat datang kembali di Sistem Informasi Persediaan Barang Gudang Material!</h2>
            <p class="text-sm">
                Sistem Informasi Persediaan Barang Gudang Material adalah aplikasi berbasis web yang digunakan untuk memudahkan dalam melakukan pencatatan dan pengontrolan stok barang.
                pencatatan transaksi barang masuk dan barang keluar, serta mempercepat dalam proses pembuatan laporan.
            </p>
        </div>
    </div>

    <!-- Data Cards -->
    <div class="grid grid-cols-3 gap-4 mb-6">
        <div class="bg-[#DFDFDF] shadow-md rounded-lg p-4 flex items-center justify-between">
            <div>
                <h3 class="font-semibold">Data Barang</h3>
                <p class="text-2xl font-bold">90</p>
            </div>
            <i class="fas fa-box text-blue-600 text-3xl"></i>
        </div>
        <div class="bg-[#DFDFDF] shadow-md rounded-lg p-4 flex items-center justify-between">
            <div>
                <h3 class="font-semibold">Data Barang Masuk</h3>
                <p class="text-2xl font-bold">2000</p>
            </div>
            <i class="fas fa-arrow-down text-yellow-600 text-3xl"></i>
        </div>
        <div class="bg-[#DFDFDF] shadow-md rounded-lg p-4 flex items-center justify-between">
            <div>
                <h3 class="font-semibold">Data Barang Keluar</h3>
                <p class="text-2xl font-bold">100</p>
            </div>
            <i class="fas fa-arrow-up text-gray-600 text-3xl"></i>
        </div>
    </div>

    <!-- Chart Placeholder -->
    <div class="bg-[#DFDFDF] shadow-md rounded-lg p-6">
        <h3 class="font-semibold mb-4">Stok Barang Telah Mencapai Batas Minimum</h3>
        <div class="h-40 bg-gray-200 rounded-lg flex items-center justify-center">
            <span class="text-gray-500">[ Chart Placeholder ]</span>
        </div>
    </div>
@endsection
