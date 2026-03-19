<?php
date_default_timezone_set("Asia/Jakarta");

$waktu = date("l, d F Y - H:i:s");

$fitur = [

[
"judul" => "Professional Career",
"deskripsi" => "Manage top European clubs in the world.",
"gambar" => "assets/trophy.jpg"
],

[
"judul" => "Tactical Freedom",
"deskripsi" => "Build your own strategy and formation.",
"gambar" => "assets/tactics.jpg"
],

[
"judul" => "Youth Development",
"deskripsi" => "Develop future stars with your own wonderkids.",
"gambar" => "assets/youth.jpg"
],

[
"judul" => "Global Competition",
"deskripsi" => "Compete in international tournaments.",
"gambar" => "assets/trophy.jpg"
]

];
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">
<title>FM26 Application Website</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">

</head>

<body>

<nav class="navbar navbar-expand-lg custom-navbar fixed-top">

<div class="container-fluid px-4">

<a class="navbar-brand d-flex align-items-center" href="#">
<img src="assets/FM26 Logo.webp" class="nav-logo me-2">
</a>

<div class="collapse navbar-collapse justify-content-end">

<ul class="navbar-nav align-items-center">

<li class="nav-item">
<a class="nav-link nav-custom" href="index.php">Home</a>
</li>

<li class="nav-item ms-3">
<a class="nav-link nav-custom" href="profil.php">Profile</a>
</li>

<li class="nav-item ms-3">
<a href="form.php" class="btn btn-apply ms-2">Apply Now</a>
</li>

</ul>

</div>
</div>
</nav>


<section class="hero">
<div class="hero-content text-center">
<h1 class="hero-title">FOOTBALL MANAGER 2026</h1>
<div class="hero-divider"></div>
<h2 class="hero-subtitle">APPLICATION WEBSITE</h2>
<p class="server-time">Server Time : <?php echo $waktu; ?></p>
<a href="form.php" class="btn btn-green mt-4 px-5 py-3">APPLY NOW</a>

</div>

</section>
<section class="container card-section">
<h3 class="text-center mb-5">Game Features</h3>

<div class="row">

<?php
foreach($fitur as $f){
?>

<div class="col-md-3">

<div class="card custom-card">

<img src="<?php echo $f['gambar']; ?>" class="card-img-top">

<div class="card-body text-center">

<h5><?php echo $f['judul']; ?></h5>

<p><?php echo $f['deskripsi']; ?></p>

</div>

</div>

</div>

<?php } ?>

</div>

</section>


<section class="stats-section text-center">

<div class="container">

<h3 class="mb-4">Game Statistics</h3>

<div class="row">

<div class="col-md-4">
<h2>50+</h2>
<p>Professional Clubs</p>
</div>

<div class="col-md-4">
<h2>20+</h2>
<p>Competitions</p>
</div>

<div class="col-md-4">
<h2>1000+</h2>
<p>Players Database</p>
</div>

</div>

</div>

</section>


<footer class="footer">

<div class="container text-center">

<p>© 2026 FM26 Club Manager Application</p>

</div>

</footer>

</body>
</html>
