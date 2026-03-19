<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $hiu = "halo";
    $angka = "2";
    $pi = 3.24;

    $nama = array("wahid","firnas","atsal");
    $biodata = array(
        array("wahid", 20),
        array("wahid". 30)
    );


    echo "halo $nama[0]";
    echo $biodata[0][1];
    ?>
    <p>hai <?=$nama[0] ?></p>
</body>
</html>