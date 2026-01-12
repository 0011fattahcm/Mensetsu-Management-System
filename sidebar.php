<!-- sidebar.php -->
<div class="w-64 bg-gray-900 text-white shadow-lg transition duration-300">
    <div class="p-4 text-lg text-center font-bold border-b border-gray-700">面接管理システム</div>
    <div class="w-full p-4">
        <a href="index.php" class="block text-center bg-blue-600 hover:bg-blue-500 p-2 rounded transition duration-300 <?= (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'bg-purple-600' : '' ?>"> ダッシュボード </a>
    </div>
    <div class="mt-2">
        <ul>
            <li class="hover:bg-purple-600 transition duration-300">
                <a href="bidang_kerja.php?bidang=1" class="flex items-center p-2 rounded <?= (basename($_SERVER['PHP_SELF']) == 'bidang_kerja.php' && $_GET['bidang'] == 1) ? 'bg-purple-600' : '' ?>">
                    <span class="flex-1">食品加工</span>
                    <i class="fas fa-utensils text-blue-300"></i>
                </a>
            </li>
            <li class="hover:bg-purple-600 transition duration-300">
                <a href="bidang_kerja.php?bidang=2" class="flex items-center p-2 rounded <?= (basename($_SERVER['PHP_SELF']) == 'bidang_kerja.php' && $_GET['bidang'] == 2) ? 'bg-purple-600' : '' ?>">
                    <span class="flex-1">外食</span>
                    <i class="fas fa-utensils text-blue-300"></i>
                </a>
            </li>
            <li class="hover:bg-purple-600 transition duration-300">
                <a href="bidang_kerja.php?bidang=3" class="flex items-center p-2 rounded <?= (basename($_SERVER['PHP_SELF']) == 'bidang_kerja.php' && $_GET['bidang'] == 3) ? 'bg-purple-600' : '' ?>">
                    <span class="flex-1">プラスチック成形</span>
                    <i class="fas fa-cogs text-blue-300"></i>
                </a>
            </li>
            <li class="hover:bg-purple-600 transition duration-300">
                <a href="bidang_kerja.php?bidang=4" class="flex items-center p-2 rounded <?= (basename($_SERVER['PHP_SELF']) == 'bidang_kerja.php' && $_GET['bidang'] == 4) ? 'bg-purple-600' : '' ?>">
                    <span class="flex-1">畜産農業</span>
                    <i class="fas fa-tractor text-blue-300"></i>
                </a>
            </li>
            <li class="hover:bg-purple-600 transition duration-300">
                <a href="bidang_kerja.php?bidang=5" class="flex items-center p-2 rounded <?= (basename($_SERVER['PHP_SELF']) == 'bidang_kerja.php' && $_GET['bidang'] == 5) ? 'bg-purple-600' : '' ?>">
                    <span class="flex-1">農業</span>
                    <i class="fas fa-seedling text-blue-300"></i>
                </a>
            </li>
            <li class="hover:bg-purple-600 transition duration-300">
                <a href="bidang_kerja.php?bidang=6" class="flex items-center p-2 rounded <?= (basename($_SERVER['PHP_SELF']) == 'bidang_kerja.php' && $_GET['bidang'] == 6) ? 'bg-purple-600' : '' ?>">
                    <span class="flex-1">介護職</span>
                    <i class="fas fa-user-nurse text-blue-300"></i>
                </a>
            </li>
            <li class="hover:bg-purple-600 transition duration-300">
                <a href="bidang_kerja.php?bidang=7" class="flex items-center p-2 rounded <?= (basename($_SERVER['PHP_SELF']) == 'bidang_kerja.php' && $_GET['bidang'] == 7) ? 'bg-purple-600' : '' ?>">
                    <span class="flex-1">製造業</span>
                    <i class="fas fa-industry text-blue-300"></i>
                </a>
            </li>
            <li class="hover:bg-purple-600 transition duration-300">
                <a href="bidang_kerja.php?bidang=8" class="flex items-center p-2 rounded <?= (basename($_SERVER['PHP_SELF']) == 'bidang_kerja.php' && $_GET['bidang'] == 8) ? 'bg-purple-600' : '' ?>">
                    <span class="flex-1">ビルクリーニング</span>
                    <i class="fas fa-building text-blue-300"></i>
                </a>
            </li>
            <li class="hover:bg-purple-600 transition duration-300">
                <a href="bidang_kerja.php?bidang=9" class="flex items-center p-2 rounded <?= (basename($_SERVER['PHP_SELF']) == 'bidang_kerja.php' && $_GET['bidang'] == 9) ? 'bg-purple-600' : '' ?>">
                    <span class="flex-1">自動車整備</span>
                    <i class="fas fa-car text-blue-300"></i>
                </a>
            </li>
            <li class="hover:bg-purple-600 transition duration-300">
                <a href="bidang_kerja.php?bidang=10" class="flex items-center p-2 rounded <?= (basename($_SERVER['PHP_SELF']) == 'bidang_kerja.php' && $_GET['bidang'] == 10) ? 'bg-purple-600' : '' ?>">
                    <span class="flex-1">機械加工</span>
                    <i class="fas fa-cogs text-blue-300"></i>
                </a>
            </li>
            <li class="hover:bg-purple-600 transition duration-300">
                <a href="bidang_kerja.php?bidang=11" class="flex items-center p-2 rounded <?= (basename($_SERVER['PHP_SELF']) == 'bidang_kerja.php' && $_GET['bidang'] == 11) ? 'bg-purple-600' : '' ?>">
                    <span class="flex-1">溶接</span>
                    <i class="fas fa-wrench text-blue-300"></i>
                </a>
            </li>
            <li class="hover:bg-purple-600 transition duration-300">
                <a href="bidang_kerja.php?bidang=12" class="flex items-center p-2 rounded <?= (basename($_SERVER['PHP_SELF']) == 'bidang_kerja.php' && $_GET['bidang'] == 12) ? 'bg-purple-600' : '' ?>">
                    <span class="flex-1">機械修理</span>
                    <i class="fas fa-wrench text-blue-300"></i>
                </a>
            </li>
            <li class="hover:bg-purple-600 transition duration-300">
                <a href="bidang_kerja.php?bidang=13" class="flex items-center p-2 rounded <?= (basename($_SERVER['PHP_SELF']) == 'bidang_kerja.php' && $_GET['bidang'] == 13) ? 'bg-purple-600' : '' ?>">
                    <span class="flex-1">金属プレス</span>
                    <i class="fas fa-industry text-blue-300"></i>
                </a>
            </li>
            <li class="hover:bg-purple-600 transition duration-300">
                <a href="bidang_kerja.php?bidang=14" class="flex items-center p-2 rounded <?= (basename($_SERVER['PHP_SELF']) == 'bidang_kerja.php' && $_GET['bidang'] == 14) ? 'bg-purple-600' : '' ?>">
                    <span class="flex-1">その他</span>
                    <i class="fas fa-ellipsis-h text-blue-300"></i>
                </a>
            </li>
        </ul>
    </div>
    <div class="w-full p-4">
        <a href="#" onclick="openLogoutModal()" class="block text-center bg-red-600 hover:bg-red-500 p-2 rounded transition duration-300">ログアウト</a>
    </div>
</div>

<!-- Modal Konfirmasi Logout -->
<div id="logoutConfirmationModal" class="fixed inset-0 bg-gray-800 bg-opacity-50 hidden flex items-center justify-center min-h-screen z-50">
    <div class="bg-gray-900 p-6 rounded-lg shadow-lg w-96 modal">
        <h2 class="text-xl font-bold mb-4">ログアウトの確認</h2>
        <p id="logoutModalMessage" class="mb-4">本当にログアウトしてもよろしいですか？</p>
        <div class="flex justify-end">
            <button onclick="closeLogoutModal()" class="bg-gray-500 text-white px-4 py-2 rounded mr-2">キャンセル</button>
            <button id="confirmLogoutBtn" class="bg-red-600 text-white px-4 py-2 rounded">ログアウト</button>
        </div>
    </div>
</div>

<!-- JavaScript untuk Modal Konfirmasi Logout -->
<script>
    // Membuka modal konfirmasi logout
    function openLogoutModal() {
        document.getElementById('logoutConfirmationModal').classList.remove('hidden');
    }

    // Menutup modal konfirmasi logout
    function closeLogoutModal() {
        document.getElementById('logoutConfirmationModal').classList.add('hidden');
    }

    // Aksi setelah tombol logout dikonfirmasi
    document.getElementById('confirmLogoutBtn').onclick = function() {
        window.location.href = 'logout.php'; // Redirect ke halaman logout
    };
</script>