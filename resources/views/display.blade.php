<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>DISFO - Kebutuhan Tenaga Kerja</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-blue-900 text-white overflow-hidden">

<!-- HEADER -->
<div class="p-6 flex justify-between items-center border-b border-blue-700">
    <div>
        <h1 class="text-3xl font-bold">PT. BINA UTAMA SAKTI</h1>
        <p class="text-blue-200">Informasi Kebutuhan Tenaga Kerja</p>
    </div>
    <div id="clock" class="text-xl"></div>
</div>

<!-- CONTENT -->
<div class="p-6 grid grid-cols-4 gap-6">
    <!-- CARD SAMPLE -->
    <div class="bg-blue-800 p-5 rounded-xl shadow-lg">
        <span class="px-3 py-1 bg-blue-500 rounded text-sm">Baru</span>
        <h2 class="mt-3 text-xl font-bold">PT. Contoh</h2>
        <p>Posisi: Security</p>
        <p>Jumlah: 5 orang</p>
        <p>Lokasi: Jakarta</p>
        <p>Deadline: 20 Desember 2024</p>
    </div>
</div>

<!-- FOOTER RUNNING TEXT -->
<div class="absolute bottom-0 w-full bg-blue-800 py-3">
    <marquee>
        📢 Informasi Kebutuhan Tenaga Kerja akan tampil otomatis di sini
    </marquee>
</div>

<script>
setInterval(() => {
    document.getElementById('clock').innerText =
        new Date().toLocaleString('id-ID');
}, 1000);
</script>

</body>
</html>
