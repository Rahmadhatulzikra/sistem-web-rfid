<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
include '../inc/koneksi.php';

// Ambil parameter filter dari GET
$shift   = isset($_GET['shift']) ? $_GET['shift'] : '';
$tanggal = isset($_GET['tanggal']) ? $_GET['tanggal'] : '';
$search  = isset($_GET['search']) ? $_GET['search'] : '';

// Query dasar
$sql = "SELECT * FROM data WHERE 1";
if (!empty($shift)) {
    $sql .= " AND shift = '" . mysqli_real_escape_string($conn, $shift) . "'";
}
if (!empty($tanggal)) {
    $sql .= " AND tanggal = '" . mysqli_real_escape_string($conn, $tanggal) . "'";
}
if (!empty($search)) {
    $sql .= " AND (nama LIKE '%" . mysqli_real_escape_string($conn, $search) . "%' OR id LIKE '%" . mysqli_real_escape_string($conn, $search) . "%')";
}
$sql .= " ORDER BY tanggal DESC, waktu DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Keluar Masuk</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
        .btn-animate:active {
            transform: scale(0.95);
            transition: transform 0.1s ease;
        }
        .btn-animate {
            transition: transform 0.2s ease;
        }
        @media print {
            form,
            #shift,
            label[for="shift"],
            .btn-animate,
            a[href="logout.php"],
            button[onclick="window.print()"] {
                display: none !important;
            }
            main {
                margin-top: 0 !important;
            }
            table {
                width: 100% !important;
            }

        @media print {
        footer {
            display: none !important;
                }
            }
        }
    </style>
</head>

<body class="bg-gray-100 min-h-screen">
    <!-- Header -->
    <header class="bg-white shadow-md p-4 flex flex-col lg:flex-row lg:justify-between lg:items-center gap-4 sticky top-0 z-10">
        <h1 class="flex items-center gap-3 text-2xl font-extrabold text-indigo-700 tracking-wide w-full lg:w-auto text-center lg:text-left">
            <img src="../layout/pertamina.jpg" alt="Pertamina Logo" class="w-12 h-auto" />
            Riwayat Keluar Masuk
        </h1>
        <form method="get" class="flex flex-wrap gap-3 w-full lg:w-auto items-center justify-center lg:justify-end">
            <input type="text" name="search" placeholder="Cari nama atau ID..." value="<?= $search ?>" class="border-gray-300 rounded px-3 py-2 shadow-sm focus:ring focus:ring-indigo-300">
            <div class="flex gap-2">
                <button type="submit" class="btn-animate bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">Search</button>
                <a href="logout.php" class="btn-animate bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600 transition">Logout</a>
            </div>
        </form>
    </header>

    <!-- Waktu & Tanggal -->
    <div class="text-sm text-gray-600 text-center mb-4">
        <span id="realtime-clock" class="font-semibold text-indigo-600"></span>
    </div>

    <script>
        function updateClock() {
            const now = new Date();
            const waktu = now.toLocaleTimeString('id-ID');
            const tanggal = now.toLocaleDateString('id-ID', { year: 'numeric', month: 'long', day: 'numeric' });
            document.getElementById("realtime-clock").textContent = `${tanggal} | ${waktu}`;
        }
        setInterval(updateClock, 1000);
        updateClock();
    </script>

    <!-- Konten -->
    <main class="p-6">
        <div class="bg-white rounded-lg shadow p-4">
            <h2 class="text-xl font-semibold mb-4 text-gray-700">Data Kendaraan</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm text-center border border-gray-200">
                    <thead class="bg-indigo-100 text-gray-800 font-medium">
                        <tr>
                            <th class="py-2 px-3">No.</th>
                            <th class="py-2 px-3">ID Karyawan</th>
                            <th class="py-2 px-3">Nama</th>
                            <th class="py-2 px-3">Shift</th>
                            <th class="py-2 px-3">Tanggal</th>
                            <th class="py-2 px-3">Waktu</th>
                            <th class="py-2 px-3">Keterangan</th>
                            <th class="py-2 px-3">Status</th>
                        </tr>
                    </thead>
                    <tbody id="table-body" class="bg-white divide-y divide-gray-100">
                        <?php
                        $no = 1;
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo "<tr class='hover:bg-gray-50'>";
                            echo "<td class='py-2 px-3'>{$no}</td>";
                            echo "<td class='py-2 px-3'>{$row['id']}</td>";
                            echo "<td class='py-2 px-3'>{$row['nama']}</td>";
                            echo "<td class='py-2 px-3'>{$row['shift']}</td>";
                            echo "<td class='py-2 px-3'>{$row['tanggal']}</td>";
                            echo "<td class='py-2 px-3'>{$row['waktu']}</td>";
                            echo "<td class='py-2 px-3'>{$row['keterangan']}</td>";
                            echo "<td class='py-2 px-3'>{$row['status']}</td>";
                            echo "</tr>";
                            $no++;
                        }
                        ?>
                    </tbody>
                </table>
            </div>

            <!-- Filter dan Tombol Cetak -->
            <div class="mt-6 flex flex-col lg:flex-row items-center justify-between gap-4">
                <!-- Dropdown Shift -->
                <div class="flex items-center gap-2">
                    <label for="shift" class="text-sm font-medium text-gray-700">Pilih Shift:</label>
                    <select name="shift" id="shift" onchange="this.form.submit()" class="border-gray-300 rounded px-3 py-2 shadow-sm focus:ring focus:ring-indigo-300">
                        <option value="">-- Semua Shift --</option>
                        <?php
                        $shiftQuery = mysqli_query($conn, "SELECT DISTINCT shift FROM data ORDER BY shift ASC");
                        while ($rowShift = mysqli_fetch_assoc($shiftQuery)) {
                            $value = htmlspecialchars($rowShift['shift']);
                            $selected = ($shift == $value) ? 'selected' : '';
                            echo "<option value=\"$value\" $selected>$value</option>";
                        }
                        ?>
                    </select>
                </div>

                <!-- Tombol Cetak -->
                <div>
                    <button onclick="window.print()" class="btn-animate bg-green-600 text-white px-5 py-2 rounded hover:bg-green-700 transition">Cetak PDF</button>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
        <footer class="fixed bottom-0 left-0 bg-white/70 backdrop-blur-sm text-gray-600 text-sm px-3 py-2 shadow-md w-full sm:w-fit z-50">
            <div class="flex flex-col sm:flex-row items-center gap-2 sm:gap-3 text-center sm:text-left">
                <img src="../layout/logo.jpeg" alt="Logo PT. ROBYS TECH INTEGRATION" class="w-14 sm:w-12 h-auto" />
                <div class="leading-tight">
                    <div class="font-semibold text-sm text-gray-800">PT. ROBYS TECH INTEGRATION</div>
                    <div class="text-xs">Smart Solutions for Smart Infrastructure</div>
                    <div class="text-xs text-gray-500 mt-1">&copy; <?= date("Y") ?> PT. ROBYS TECH INTEGRATION</div>
                </div>
            </div>
        </footer>

    </div>

    <!-- Fetch Data Realtime -->
    <script>
        function fetchDataRealtime() {
            const shift  = document.getElementById("shift")?.value ?? "";
            const search = document.querySelector("input[name='search']")?.value ?? "";

            const params = new URLSearchParams({ shift: shift, search: search });

            fetch("get_data.php?" + params.toString())
                .then(response => response.text())
                .then(html => {
                    document.getElementById("table-body").innerHTML = html;
                })
                .catch(error => {
                    console.error("Gagal mengambil data realtime:", error);
                });
        }

        setInterval(fetchDataRealtime, 2000);
        window.onload = fetchDataRealtime;
    </script>
</body>
</html>
