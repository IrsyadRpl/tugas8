<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Kalkulator Sederhana</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

  <div class="bg-white shadow-xl rounded-2xl p-8 w-96">
    <h2 class="text-2xl font-bold text-center mb-6 text-gray-700">Kalkulator</h2>

    <form method="GET" class="space-y-4">
      <input type="number" name="ang1" placeholder="Angka 1"
        class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
      
      <input type="number" name="ang2" placeholder="Angka 2"
        class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">

      <div class="flex justify-between items-center">
        <label class="flex items-center space-x-2">
          <input type="radio" name="op" value="tmb" class="text-blue-600 focus:ring-blue-500">
          <span>+</span>
        </label>
        <label class="flex items-center space-x-2">
          <input type="radio" name="op" value="krg" class="text-blue-600 focus:ring-blue-500">
          <span>-</span>
        </label>
        <label class="flex items-center space-x-2">
          <input type="radio" name="op" value="pkl" class="text-blue-600 focus:ring-blue-500">
          <span>x</span>
        </label>
        <label class="flex items-center space-x-2">
          <input type="radio" name="op" value="bgi" class="text-blue-600 focus:ring-blue-500">
          <span>÷</span>
        </label>
      </div>

      <button type="submit"
        class="w-full bg-blue-600 text-white font-semibold py-2 rounded-lg hover:bg-blue-700 transition duration-200">
        Hitung
      </button>
    </form>

    <?php
    if (isset($_GET['ang1']) && isset($_GET['ang2']) && isset($_GET['op'])) {
        $ang1 = $_GET['ang1'];
        $ang2 = $_GET['ang2'];
        $op = $_GET['op'];
        $hasil = "";

        if ($op == "tmb") {
            $hasil = $ang1 + $ang2;
        } else if ($op == "krg") {
            $hasil = $ang1 - $ang2;
        } else if ($op == "pkl") {
            $hasil = $ang1 * $ang2;
        } else if ($op == "bgi") {
            if ($ang2 != 0) {
                $hasil = $ang1 / $ang2;
            } else {
                $hasil = "Tidak bisa dibagi 0";
            }
        }

        echo "<div class='mt-6 p-4 bg-gray-100 rounded-lg text-center text-lg font-bold text-gray-800'>Hasil: $hasil</div>";
    }
    ?>
  </div>

</body>
</html>
