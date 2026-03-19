<?php

$profil = [

"nama" => "Wahid Firnas Atsal",
"nim" => "124250066",
"kelas" => "SI-B",
"klub" => "Manchester United",
"liga" => "Premier League",
"spesialis" => "Attacking Tactics"

];

?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">
<title>Manager Profile</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">

</head>

<body class="profile-page">

<div class="container mt-5">

<div class="manager-card mx-auto text-center" style="max-width:500px;">

<img src="assets/profile.jpeg" class="profile-img mb-3">

<h3><?php echo $profil['nama']; ?></h3>

<h6 class="text-light opacity-75">
<?php echo $profil['nim']; ?> / <?php echo $profil['kelas']; ?>
</h6>

<hr>

<p><strong>Current Club:</strong> <?php echo $profil['klub']; ?></p>

<p><strong>League:</strong> <?php echo $profil['liga']; ?></p>

<p><strong>Speciality:</strong>
<span class="badge bg-success">
<?php echo $profil['spesialis']; ?>
</span>
</p>

<a href="index.php" class="btn btn-green mt-3">
Back to Home
</a>

</div>

</div>

</body>

</html>
