<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kalkulator Array Map</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="bg-white shadow-lg rounded-2xl p-6 w-96">
        <h1 class="text-2xl font-bold text-center mb-4 text-indigo-600">🧮 Kalkulator Array Map</h1>

        <form method="post" class="space-y-3">
            <div>
                <label class="block font-medium">Angka Pertama:</label>
                <input type="text" name="angka1" required class="border w-full p-2 rounded" placeholder="contoh: 2,4,6">
            </div>

            <div>
                <label class="block font-medium">Angka Kedua :</label>
                <input type="text" name="angka2" required class="border w-full p-2 rounded" placeholder="contoh: 1,3,5">
            </div>

            <div>
                <label class="block font-medium">Operasi:</label>
                <select name="operasi" class="border w-full p-2 rounded">
                    <option value="tambah">Tambah (+)</option>
                    <option value="kurang">Kurang (-)</option>
                    <option value="kali">Kali (×)</option>
                    <option value="bagi">Bagi (÷)</option>
                </select>
            </div>

            <button type="submit" name="hitung" class="bg-indigo-600 hover:bg-indigo-700 text-white w-full py-2 rounded">
                Hitung
            </button>
        </form>

        <?php
        if (isset($_POST['hitung'])) {
            $angka1 = explode(',', str_replace(' ', '', $_POST['angka1']));
            $angka2 = explode(',', str_replace(' ', '', $_POST['angka2']));
            $operasi = $_POST['operasi'];

            if (count($angka1) !== count($angka2)) {
                echo "<p class='mt-4 text-red-600 text-center'>❌ Jumlah elemen harus sama!</p>";
            } else {
                $hasil = array_map(function ($a, $b) use ($operasi) {
                    switch ($operasi) {
                        case 'tambah': return $a + $b;
                        case 'kurang': return $a - $b;
                        case 'kali': return $a * $b;
                        case 'bagi': return ($b != 0) ? $a / $b : '∞';
                    }
                }, $angka1, $angka2);

                echo "<div class='mt-4 p-3 bg-green-50 border rounded'>";
                echo "<p class='font-semibold text-green-700 mb-1'>Hasil:</p>";
                echo "<p class='text-lg'>" . implode(', ', $hasil) . "</p>";
                echo "</div>";
            }
        }
        ?>
    </div>
</body>
</html>
