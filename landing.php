<?php

$nama = $_POST['nama'] ?? "";
$umur = $_POST['umur'] ?? "";
$lisensi = $_POST['lisensi'] ?? "";
$klub = $_POST['klub'] ?? "";
$gaya = $_POST['gaya'] ?? [];

$error = "";
$liga = ""; 

if($nama == "" || $umur == "" || $lisensi == "" || $klub == ""){
    $error = "Please complete the form, including selecting a club.";
}

$liga_club = [
    "Premier League" => ["Manchester United", "Liverpool", "Arsenal"],
    "Serie A" => ["Juventus", "AC Milan", "Inter Milan"],
    "La Liga" => ["Real Madrid", "Barcelona", "Atletico Madrid"]
];

if($klub != "") {
    foreach($liga_club as $nama_liga => $daftar_klub) {
        if(in_array($klub, $daftar_klub)) {
            $liga = $nama_liga; 
            break; 
          }
    }
}

$logo_club = [
    "Manchester United" => "assets/mu.png",
    "Liverpool" => "assets/liverpool.png",
    "Arsenal" => "assets/arsenal.png",

    "Juventus" => "assets/Juventus.png",
    "AC Milan" => "assets/Milan.png",
    "Inter Milan" => "assets/Inter.png",

    "Real Madrid" => "assets/Madrid.webp",
    "Barcelona" => "assets/Barcelona.webp",
    "Atletico Madrid" => "assets/Atletico.png"
];

$logo = $logo_club[$klub] ?? "";

$level = "";

if($umur >= 17 && $umur <= 25){
    $level = "Young Manager";
}
elseif($umur >= 26 && $umur <= 40){
    $level = "Professional Manager";
}
elseif($umur > 40){
    $level = "Veteran Manager";
}
elseif($umur != ""){
    $level = "Invalid Age";
}

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Application Result</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="profile-page">

<div class="container mt-5">
    <div class="manager-card mx-auto text-light" style="max-width:600px;">
        <div class="success-header mb-4 text-center">Application Result</div>

        <?php
        if($error != ""){
            echo "<p class='text-danger text-center fw-bold'>$error</p>";
        }
        else{
        ?>

        <div class="text-center mb-3">
            <?php
            if($logo != ""){
                echo "<img src='$logo' class='club-logo'>";
            }
            ?>
        </div>

        <div class="manager-info">
            <p><strong>Name :</strong> <?php echo htmlspecialchars($nama); ?></p>
            <p><strong>Age :</strong> <?php echo htmlspecialchars($umur); ?></p>
            <p><strong>Manager Level :</strong> <?php echo $level; ?></p>
            <p><strong>License :</strong> <?php echo htmlspecialchars($lisensi); ?></p>
            <p><strong>League :</strong> <?php echo htmlspecialchars($liga); ?></p>
            <p><strong>Club :</strong> <?php echo htmlspecialchars($klub); ?></p>
        </div>

        <p><strong>Play Style :</strong>
            <?php
            if(!empty($gaya)){
                foreach($gaya as $g){
                    echo "<span class='badge bg-success me-1'>".htmlspecialchars($g)."</span>";
                }
            }
            else{
                echo "<span class='text-warning'>No play style selected</span>";
            }
            ?>
        </p>

        <?php } ?>

        <div class="text-center mt-4">
            <a href="index.php" class="btn btn-green px-4">Back to Home</a>
        </div>

    </div>
</div>

</body>
</html>