<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalkulator Eval PHP</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">

    <div class="bg-white shadow-lg rounded-2xl p-6 w-80">
        <h2 class="text-2xl font-bold text-center mb-4">🧮 Eval Kalkulator</h2>

        <form method="post" class="flex flex-col gap-3">
            <input 
                type="text" 
                name="expression" 
                placeholder="Contoh: 12+5*2" 
                value="<?php echo isset($_POST['expression']) ? htmlspecialchars($_POST['expression']) : ''; ?>" 
                class="border border-gray-300 p-2 rounded text-lg text-center focus:outline-none focus:ring-2 focus:ring-blue-400"
                required
            >
            <button 
                type="submit" 
                class="bg-blue-500 hover:bg-blue-600 text-white py-2 rounded-lg transition">
                Hitung
            </button>
        </form>

        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $expression = $_POST['expression'];

            // Hanya izinkan angka dan operator dasar
            if (preg_match('/^[0-9+\-*/(). ]+$/', $expression)) {
                try {
                    // Gunakan eval untuk menghitung ekspresi
                    $result = eval("return $expression;");
                    echo "<div class='mt-4 p-3 bg-green-100 text-center rounded-lg'>
                            <p class='font-semibold text-lg'>Hasil: <span class='text-blue-600'>$result</span></p>
                          </div>";
                } catch (Throwable $e) {
                    echo "<p class='text-red-500 mt-4 text-center'>Ekspresi tidak valid!</p>";
                }
            } else {
                echo "<p class='text-red-500 mt-4 text-center'>Input tidak valid!</p>";
            }
        }
        ?>
    </div>

</body>
</html>
