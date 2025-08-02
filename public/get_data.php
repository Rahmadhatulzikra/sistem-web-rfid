<?php
include '../inc/koneksi.php';

// Filter dari GET (optional)
$shift = isset($_GET['shift']) ? $_GET['shift'] : '';
$search = isset($_GET['search']) ? $_GET['search'] : '';

$sql = "SELECT * FROM data WHERE 1";
if (!empty($shift)) {
    $sql .= " AND shift = '" . mysqli_real_escape_string($conn, $shift) . "'";
}
if (!empty($search)) {
    $sql .= " AND (nama LIKE '%" . mysqli_real_escape_string($conn, $search) . "%' OR id LIKE '%" . mysqli_real_escape_string($conn, $search) . "%')";
}
$sql .= " ORDER BY tanggal DESC, waktu DESC";

$result = mysqli_query($conn, $sql);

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
