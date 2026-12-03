<?php 
require 'config.php'; 
cek_login();
// include 'sidebar.php'; // bagian sidebar sudah disertakan di bawah
// include 'header.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekam Medis | Pelayanan Kebidanan - ODELIA</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/font-awesome@4.7.0/css/font-awesome.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8fafc;
        }
        .sidebar-link.active {
            background-color: #fee2e2;
            color: #dc2626;
            border-left: 3px solid #dc2626;
        }
        .card-anc { background: linear-gradient(90deg, #dcfce7, #eafce8); border: 1px solid #bbf7d0; }
        .card-inc { background: linear-gradient(90deg, #dbeafe, #e0f2fe); border: 1px solid #bfdbfe; }
        .card-pnc { background: linear-gradient(90deg, #f3e8ff, #f5f0ff); border: 1px solid #e9d5ff; }
        .card-kb  { background: linear-gradient(90deg, #fee2e2, #fef2f2); border: 1px solid #fecaca; }
        .card-service:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(0,0,0,0.08); transition: all 0.3s ease; }
    </style>
</head>
<body class="flex h-screen overflow-hidden">

    <!-- ===== SIDEBAR ===== -->
    <aside class="w-64 bg-white shadow-sm flex flex-col">
        <!-- Brand -->
        <div class="p-4 flex items-center gap-2 border-b">
            <span class="text-xl font-bold text-indigo-900">ODELIA</span>
        </div>

        <!-- Profile -->
        <div class="p-4 border-b">
            <div class="flex items-center gap-3">
                <img src="https://picsum.photos/id/64/80/80" alt="Foto Profil" class="w-14 h-14 rounded-full object-cover">
                <div>
                    <h3 class="font-bold text-gray-800 text-sm">Siti Shofiah</h3>
                    <p class="text-xs text-gray-500">3322.180.0515</p>
                    <span class="inline-block mt-1 bg-red-600 text-white text-xs px-2 py-0.5 rounded">BIDAN DELIMA</span>
                </div>
            </div>
            <div class="mt-2 flex items-center gap-2 text-sm text-gray-600">
                <i class="fa fa-id-card-o text-green-600"></i>
                <span>11516098636</span>
            </div>
        </div>

        <!-- Menu -->
        <nav class="flex-1 px-2 py-4 overflow-y-auto">
            <ul class="space-y-1">
                <li><a href="#" class="flex items-center gap-3 px-3 py-2 text-gray-700 hover:bg-gray-100 rounded text-sm">
                    <i class="fa fa-home text-gray-500"></i> Home
                </a></li>
                <li><a href="#" class="flex items-center gap-3 px-3 py-2 text-gray-700 hover:bg-gray-100 rounded text-sm">
                    <i class="fa fa-envelope-o text-gray-500"></i> Inbox
                </a></li>
            </ul>

            <div class="mt-6">
                <p class="px-3 text-xs font-semibold text-gray-400 uppercase tracking-wider">LAYANAN</p>
                <ul class="mt-2 space-y-1">
                    <li>
                        <a href="#" class="flex items-center justify-between px-3 py-2 text-gray-700 bg-gray-100 rounded text-sm">
                            <span class="flex items-center gap-2"><i class="fa fa-list-ul text-gray-500"></i> Rekam Medis</span>
                            <i class="fa fa-chevron-down text-xs text-gray-400"></i>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="sidebar-link active flex items-center gap-3 px-3 py-2 rounded text-sm">
                            <i class="fa fa-heartbeat"></i> Pelayanan Kebidanan
                        </a>
                    </li>
                    <li class="ml-4">
                        <a href="#" class="flex items-center gap-3 px-3 py-2 text-gray-600 hover:bg-gray-100 rounded text-sm">
                            Pelayanan Anak
                        </a>
                    </li>
                </ul>
            </div>

            <ul class="mt-6 space-y-1">
                <li><a href="#" class="flex items-center gap-3 px-3 py-2 text-gray-700 hover:bg-gray-100 rounded text-sm">
                    <i class="fa fa-file-text-o text-gray-500"></i> Akta Kelahiran
                </a></li>
                <li><a href="#" class="flex items-center gap-3 px-3 py-2 text-gray-700 hover:bg-gray-100 rounded text-sm">
                    <i class="fa fa-check-square-o text-gray-500"></i> Validasi
                </a></li>
                <li><a href="#" class="flex items-center gap-3 px-3 py-2 text-gray-700 hover:bg-gray-100 rounded text-sm">
                    <i class="fa fa-comments-o text-gray-500"></i> Konsultasi
                </a></li>
                <li><a href="#" class="flex items-center gap-3 px-3 py-2 text-gray-700 hover:bg-gray-100 rounded text-sm">
                    <i class="fa fa-book text-gray-500"></i> E-Learning
                </a></li>
            </ul>
        </nav>
    </aside>

    <!-- ===== MAIN CONTENT ===== -->
    <main class="flex-1 overflow-y-auto">
        <!-- Top Bar -->
        <header class="bg-white shadow-sm px-6 py-3 flex items-center justify-between">
            <h1 class="text-lg font-semibold text-gray-800">Rekam Medis | Pelayanan Kebidanan</h1>
            <div class="flex items-center gap-5 text-sm">
                <span class="flex items-center gap-1 text-green-600">
                    <span class="w-2 h-2 bg-green-500 rounded-full"></span> Online
                </span>
                <button class="text-gray-600 hover:text-gray-800"><i class="fa fa-share-alt"></i></button>
                <button class="text-gray-600 hover:text-gray-800 flex items-center gap-1">
                    <i class="fa fa-cog"></i> Pengaturan
                </button>
                <button class="text-gray-600 hover:text-gray-800 flex items-center gap-1">
                    <i class="fa fa-question-circle"></i> Bantuan
                </button>
                <button class="text-red-500 hover:text-red-700"><i class="fa fa-power-off"></i></button>
            </div>
        </header>

        <div class="p-6">
            <!-- Info Pasien & Aksi -->
            <div class="bg-white rounded-xl shadow-sm p-5 mb-6 flex flex-wrap items-center justify-between gap-4">
                <!-- Kembali + Info Pasien -->
                <div class="flex items-center gap-4">
                    <button class="text-pink-500 hover:text-pink-700 text-lg">
                        <i class="fa fa-chevron-left"></i>
                    </button>
                    <div class="w-10 h-10 bg-pink-100 rounded-full flex items-center justify-center text-pink-500">
                        <i class="fa fa-user-o"></i>
                    </div>
                    <div>
                        <h2 class="font-bold text-gray-800">Eka Susanti</h2>
                        <p class="text-sm text-gray-500">38 Tahun</p>
                    </div>
                </div>

                <!-- Info Tambahan -->
                <div class="flex items-center gap-3 flex-wrap">
                    <div class="bg-pink-50 px-3 py-2 rounded-lg flex items-center gap-2">
                        <i class="fa fa-user-circle text-pink-500 text-lg"></i>
                        <div>
                            <span class="text-xs text-gray-500">Akun Ibu</span>
                            <span class="block text-sm font-medium text-pink-600">Aktifkan</span>
                        </div>
                    </div>
                    <div class="bg-teal-50 px-3 py-2 rounded-lg flex items-center gap-2">
                        <i class="fa fa-plus-square text-teal-500 text-lg"></i>
                        <div>
                            <span class="text-xs text-gray-500">IHS Pasien</span>
                            <span class="block text-sm font-medium text-gray-700">P10999642090</span>
                        </div>
                    </div>
                    <div class="bg-green-50 px-3 py-2 rounded-lg flex items-center gap-2">
                        <i class="fa fa-exchange text-green-500 text-lg"></i>
                        <div>
                            <span class="text-xs text-gray-500">Data Satusehat</span>
                            <span class="block text-sm font-medium text-gray-700">Sinkronkan</span>
                        </div>
                        <button class="ml-2 bg-green-500 text-white rounded p-1 hover:bg-green-600 w-7 h-7 flex items-center justify-center">
                            <i class="fa fa-refresh fa-sm"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Judul Halaman -->
            <h2 class="text-xl font-bold text-gray-800 mb-5">Pilih Jenis Pelayanan</h2>

            <!-- Grid Kartu Pelayanan -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <!-- ANC -->
                <a href="anc.php?id=<?= isset($_GET['id']) ? $_GET['id'] : '' ?>" class="card-service card-anc rounded-2xl p-5 flex items-center justify-between no-underline">
                    <div>
                        <div class="w-11 h-11 bg-green-100 rounded-xl flex items-center justify-center mb-3">
                            <i class="fa fa-female text-green-600 text-xl"></i>
                        </div>
                        <h3 class="text-lg font-bold text-green-800">ANC</h3>
                        <p class="text-sm text-green-600 mb-3">Kunjungan Kehamilan</p>
                        <span class="inline-flex items-center text-green-700 font-medium text-sm">
                            Buka pelayanan <i class="fa fa-arrow-right ml-1 text-xs"></i>
                        </span>
                    </div>
                    <img src="https://picsum.photos/id/325/160/120" alt="ANC" class="w-32 h-24 rounded-xl object-cover">
                </a>

                <!-- INC -->
                <a href="partus.php?id=<?= isset($_GET['id']) ? $_GET['id'] : '' ?>" class="card-service card-inc rounded-2xl p-5 flex items-center justify-between no-underline">
                    <div>
                        <div class="w-11 h-11 bg-blue-100 rounded-xl flex items-center justify-center mb-3">
                            <i class="fa fa-heart text-blue-600 text-xl"></i>
                        </div>
                        <h3 class="text-lg font-bold text-blue-800">INC</h3>
                        <p class="text-sm text-blue-600 mb-3">Proses Persalinan</p>
                        <span class="inline-flex items-center text-blue-700 font-medium text-sm">
                            Buka pelayanan <i class="fa fa-arrow-right ml-1 text-xs"></i>
                        </span>
                    </div>
                    <img src="https://picsum.photos/id/177/160/120" alt="INC" class="w-32 h-24 rounded-xl object-cover">
                </a>

                <!-- PNC -->
                <a href="#" class="card-service card-pnc rounded-2xl p-5 flex items-center justify-between no-underline">
                    <div>
                        <div class="w-11 h-11 bg-purple-100 rounded-xl flex items-center justify-center mb-3">
                            <i class="fa fa-heartbeat text-purple-600 text-xl"></i>
                        </div>
                        <h3 class="text-lg font-bold text-purple-800">PNC</h3>
                        <p class="text-sm text-purple-600 mb-3">Masa Nifas</p>
                        <span class="inline-flex items-center text-purple-700 font-medium text-sm">
                            Buka pelayanan <i class="fa fa-arrow-right ml-1 text-xs"></i>
                        </span>
                    </div>
                    <img src="https://picsum.photos/id/22/160/120" alt="PNC" class="w-32 h-24 rounded-xl object-cover">
                </a>

                <!-- KB & Kes Pro -->
                <a href="catat_kb.php?id=<?= isset($_GET['id']) ? $_GET['id'] : '' ?>" class="card-service card-kb rounded-2xl p-5 flex items-center justify-between no-underline">
                    <div>
                        <div class="w-11 h-11 bg-red-100 rounded-xl flex items-center justify-center mb-3">
                            <i class="fa fa-calendar-check-o text-red-600 text-xl"></i>
                        </div>
                        <h3 class="text-lg font-bold text-red-800">KB & Kes Pro</h3>
                        <p class="text-sm text-red-600 mb-3">Kesehatan Reproduksi</p>
                        <span class="inline-flex items-center text-red-700 font-medium text-sm">
                            Buka pelayanan <i class="fa fa-arrow-right ml-1 text-xs"></i>
                        </span>
                    </div>
                    <img src="https://picsum.photos/id/114/160/120" alt="KB" class="w-32 h-24 rounded-xl object-cover">
                </a>
            </div>
        </div>
    </main>
</body>
</html>
