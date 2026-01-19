<?php
// Ambil nama file saat ini untuk menentukan halaman aktif
// Jika tidak ada variabel $currentPage, set default agar tidak error
if (!isset($currentPage)) {
    $currentPage = '';
}
?>
<aside class="w-64 flex-shrink-0 flex flex-col justify-between bg-gray-50/75 backdrop-blur-sm p-4 shadow-lg z-20">
    <div>
        <!-- Logo -->
        <div class="mb-10 flex items-center justify-center">
            <img src="https://storage.googleapis.com/pkg-portal-bucket/images/template/logo-PG-agro-trans-small.png" alt="[Gambar Logo Petrokimia Gresik]">
        </div>
        
        <!-- Menu Navigasi Dinamis -->
        <nav class="flex flex-col space-y-2">
            
            <!-- Tombol Jadwal Produksi (dengan sub-menu) -->
            <?php
                // Tentukan kelas CSS jika halaman 'entry_data' aktif
                $isEntryDataActive = ($currentPage == 'entry_data_production');
                $entryDataClasses = $isEntryDataActive 
                    ? 'bg-blue-100 text-blue-600 font-semibold border-l-4 border-blue-600' 
                    : 'text-gray-600 hover:bg-blue-100 hover:text-blue-600 hover:font-semibold';
            ?>
            <div>
                <!-- Link ini selalu mengarah ke entry_data_production.php -->
                <a href="entry_data_production.php" class="flex items-center justify-between space-x-3 px-4 py-3 rounded-lg transition-all duration-200 <?php echo $entryDataClasses; ?>">
                    <div class="flex items-center space-x-3">
                        <i class="fas fa-calendar-alt w-6 text-center"></i>
                        <span>Jadwal Produksi</span>
                    </div>
                    <i class="fas fa-plus text-xs"></i>
                </a>
                <!-- Sub-menu hanya tampil jika halaman 'Entry Data' aktif -->
                <?php if ($isEntryDataActive): ?>
                <div class="sub-menu flex flex-col mt-2 space-y-2 text-gray-500">
                     <a href="entry_data_production.php" class="flex items-center space-x-3 py-1 text-blue-600 font-semibold">
                        <i class="fas fa-circle fa-xs w-4 text-center"></i>
                        <span>Entry Data Jadwal Produksi</span>
                    </a>
                </div>
                <?php endif; ?>
            </div>

            <!-- Tombol Membuat Jadwal Produksi -->
            <a href="membuat_jadwal.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-all duration-200 <?php echo ($currentPage == 'membuat_jadwal') ? 'bg-blue-100 text-blue-600 font-semibold border-l-4 border-blue-600' : 'text-gray-600 hover:bg-blue-100 hover:text-blue-600 hover:font-semibold'; ?>">
                 <i class="fas fa-edit w-6 text-center"></i>
                <span>Membuat Jadwal Produksi</span>
            </a>

            <!-- Tombol Laporan Biaya -->
            <a href="financial_report.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-all duration-200 <?php echo ($currentPage == 'financial_report') ? 'bg-blue-100 text-blue-600 font-semibold border-l-4 border-blue-600' : 'text-gray-600 hover:bg-blue-100 hover:text-blue-600 hover:font-semibold'; ?>">
                <i class="fas fa-file-invoice-dollar w-6 text-center"></i>
                <span>Laporan Biaya Operasional Produksi</span>
            </a>

            <!-- Tombol Dashboard -->
            <a href="#" class="flex items-center space-x-3 px-4 py-3 text-gray-600 rounded-lg hover:bg-blue-100 hover:text-blue-600 hover:font-semibold transition-all duration-200">
                <i class="fas fa-th-large w-6 text-center"></i>
                <span>Dashboard</span>
            </a>
        </nav>
    </div>
    
    <!-- Tombol Kembali -->
    <div>
         <a href="javascript:history.back()" class="flex items-center space-x-3 px-4 py-3 text-gray-600 rounded-lg hover:bg-gray-200/50 hover:text-gray-900 transition-colors">
            <i class="fas fa-arrow-left w-6 text-center"></i>
            <span>Back</span>
        </a>
    </div>
</aside>
