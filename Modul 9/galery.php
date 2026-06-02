<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Galeri Gambar</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 20px;
        }
        h2 {
            text-align: center;
            color: #333;
        }
        .gallery-container {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            justify-content: center;
            margin-top: 20px;
        }
        .gallery-item {
            background-color: #fff;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            text-align: center;
            width: 200px;
        }
        .gallery-item img {
            max-width: 100%;
            height: 150px;
            object-fit: cover;
            border-radius: 4px;
        }
        .file-name {
            font-size: 12px;
            color: #555;
            margin-top: 8px;
            word-wrap: break-word;
        }
    </style>
</head>
<body>

    <h2>Galeri Gambar Hasil Upload</h2>

    <div class="gallery-container">
        <?php

        $filelist = glob('gambar/*');

        
        if ($filelist !== false) {
            foreach ($filelist as $filename) {

                if (is_file($filename)) {
                    $justName = basename($filename);
                    
                    echo '<div class="gallery-item">';
                    echo '    <img src="' . htmlspecialchars($filename) . '" alt="' . htmlspecialchars($justName) . '">';
                    echo '    <div class="file-name">' . htmlspecialchars($justName) . '</div>';
                    echo '</div>';
                }
            }
        }
        ?>
    </div>

</body>
</html>