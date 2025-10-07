<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalkulator Switch PHP</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">

    <div class="bg-white p-8 rounded-2xl shadow-lg w-96">
        <h2 class="text-2xl font-bold mb-6 text-center text-blue-600">🧮 Kalkulator Switch PHP</h2>

        <form method="post" action="">
            <div class="mb-4">
                <input type="number" name="angka1" placeholder="Masukkan angka pertama" 
                       class="w-full p-2 border rounded-md" required>
            </div>

            <div class="mb-4">
                <select name="operator" class="w-full p-2 border rounded-md" required>
                    <option value="">-- Pilih Operasi --</option>
                    <option value="+">Tambah (+)</option>
                    <option value="-">Kurang (-)</option>
                    <option value="*">Kali (×)</option>
                    <option value="/">Bagi (÷)</option>
                </select>
            </div>

            <div class="mb-4">
                <input type="number" name="angka2" placeholder="Masukkan angka kedua" 
                       class="w-full p-2 border rounded-md" required>
            </div>

            <button type="submit" name="hitung" 
                    class="w-full bg-blue-600 text-white p-2 rounded-md hover:bg-blue-700">
                Hitung
            </button>
        </form>

        <?php
        if (isset($_POST['hitung'])) {
            $angka1 = $_POST['angka1'];
            $angka2 = $_POST['angka2'];
            $operator = $_POST['operator'];
            $hasil = 0;

            switch ($operator) {
                case '+':
                    $hasil = $angka1 + $angka2;
                    break;
                case '-':
                    $hasil = $angka1 - $angka2;
                    break;
                case '*':
                    $hasil = $angka1 * $angka2;
                    break;
                case '/':
                    if ($angka2 != 0) {
                        $hasil = $angka1 / $angka2;
                    } else {
                        $hasil = "Tidak bisa dibagi dengan nol!";
                    }
                    break;
                default:
                    $hasil = "Operator tidak valid!";
                    break;
            }

            echo "<div class='mt-6 p-4 bg-gray-50 border rounded-md text-center'>
                    <p class='text-lg font-semibold text-gray-700'>Hasil: 
                    <span class='text-blue-600'>" . $hasil . "</span></p>
                  </div>";
        }
        ?>
    </div>

</body>
</html>
