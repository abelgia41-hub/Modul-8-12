<?php

$data_mahasiswa = [
    ["nama" => "Abelgis", "umur" => 18],
    ["nama" => "Bahlil", "umur" => 50],
    ["nama" => "Ganjar", "umur" => 45],
    ["nama" => "Dedi Mulyadi", "umur" => 46],
    ["nama" => "FufuFafa", "umur" => 34],
    ["nama" => "Jokowi", "umur" => 72],
    ["nama" => "Mas Anis", "umur" => 46],
    ["nama" => "Mulyono", "umur" => 80],
    ["nama" => "Megawati", "umur" => 100],
    ["nama" => "Puan Maharani", "umur" => 57],
    ["nama" => "Kurniawati", "umur" => 20],
    ["nama" => "Laksana", "umur" => 19],
    ["nama" => "Mega Utami", "umur" => 20],
    ["nama" => "Nugroho", "umur" => 21],
    ["nama" => "Oki Pratama", "umur" => 19]
];

$json_data = json_encode($data_mahasiswa, JSON_PRETTY_PRINT);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Konversi Array ke JSON</title>
</head>
<body style="font-family: Arial, sans-serif; padding: 20px; background-color: #f9f9f9;">

    <h2>Hasil Konversi Array PHP ke JSON (Minimal 15 Data)</h2>
    <p>Di bawah ini adalah data array PHP yang sudah sukses diubah menjadi format data JSON:</p>

    <pre style="background-color: #272822; color: #f8f8f2; padding: 15px; border-radius: 5px; overflow-x: auto; font-size: 14px; max-width: 500px;">
<?php echo $json_data; ?>
    </pre>

</body>
</html>