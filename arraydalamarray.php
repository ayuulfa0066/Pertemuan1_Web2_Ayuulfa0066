<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Array Didalam Array</title>
</head>
<body>
    <?php
        $ayu = array (
            "id" => "ayu",
            "nama" => "Ayu Ulfa",
            "age" => 20,
            "homebase" => [
                "prodi" => "Teknik Informatika",
                "fakultas" => "FTI"
            ]
        );
        var_dump($ayu);
    ?>
</body>
</html>