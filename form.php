<?php
$liga_club = [
    "Premier League" => ["Manchester United", "Liverpool", "Arsenal"],
    "Serie A" => ["Juventus", "AC Milan", "Inter Milan"],
    "La Liga" => ["Real Madrid", "Barcelona", "Atletico Madrid"]
];
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Manager Application Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>

<body class="profile-page">
    <div class="container">
        <div class="manager-card mx-auto" style="max-width:600px;">
        <h2 class="mb-3">FM26 Manager Application</h2>
        <p class="text-light opacity-75 mb-4">Please fill out the application form and select your destination club.</p>

            <form action="landing.php" method="post">
                <div class="mb-3 text-start">
                <label class="form-label text-light">Nama Lengkap</label>
                <input type="text" name="nama" class="form-control bg-dark text-white border-0" required>
                </div>

                <div class="mb-3 text-start">
                <label class="form-label text-light">Umur</label>
                <input type="number" name="umur" class="form-control bg-dark text-white border-0" min="17" max="100" required>
                </div>

                <div class="mb-3 text-start">
                    <label class="form-label text-light">Lisensi Kepelatihan</label>
                    <div class="form-check text-light">
                    <input class="form-check-input" type="radio" name="lisensi" value="National C" required>
                    <label class="form-check-label">National C</label>
                    </div>
                    <div class="form-check text-light">
                    <input class="form-check-input" type="radio" name="lisensi" value="National B">
                    <label class="form-check-label">National B</label>
                    </div>
                    <div class="form-check text-light">
                    <input class="form-check-input" type="radio" name="lisensi" value="UEFA Pro">
                    <label class="form-check-label">UEFA Pro</label>
                    </div>
                </div>

                <div class="mb-4 text-start">
                    <label class="form-label text-light">Klub Tujuan</label>
                    <select name="klub" class="form-select bg-dark text-white border-0" required>
                        <option value="">Pilih Club</option>
                        <?php
                        foreach($liga_club as $liga => $clubs){
                            echo "<optgroup label='$liga'>";
                            foreach($clubs as $club){
                                echo "<option value='$club'>$club</option>";
                            }
                             echo "</optgroup>";
                        }
                        ?>
                    </select>
                </div>

                <div class="mb-4 text-start">
                    <label class="form-label text-light">Gaya Bermain Favorit</label>
                    <div class="form-check text-light">
                        <input class="form-check-input" type="checkbox" name="gaya[]" value="Attacking">
                        <label class="form-check-label">Attacking Football</label>
                    </div>
                    <div class="form-check text-light">
                        <input class="form-check-input" type="checkbox" name="gaya[]" value="Possession">
                        <label class="form-check-label">Possession Football</label>
                    </div>
                    <div class="form-check text-light">
                        <input class="form-check-input" type="checkbox" name="gaya[]" value="Counter">
                        <label class="form-check-label">Counter Attack</label>
                    </div>
                </div>

                <div class="text-center">
                    <button type="submit" class="btn btn-green px-4 me-2">SUBMIT APPLICATION</button>
                    <button type="reset" class="btn btn-outline-light px-4">RESET</button>
                </div>

            </form>
        </div>
    </div>
</body>
</html>