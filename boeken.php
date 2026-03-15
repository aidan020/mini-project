<?php
require_once 'db.php';

// Zoeken
$zoekterm = "";
if (isset($_GET['zoek'])) {
    $zoekterm = $_GET['zoek'];
    $stmt = $conn->prepare("SELECT * FROM boeken WHERE titel LIKE :zoek OR auteur LIKE :zoek");
    $stmt->execute([':zoek' => '%' . $zoekterm . '%']);
} else {
    $stmt = $conn->query("SELECT * FROM boeken");
}

$boeken = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Boeken</title>
    <link rel="stylesheet" href="biebstyle.css">
</head>
<body>

<!-- Header -->
<header>
    <a href="index.php" class="logo">📚 Bibliotheek</a>
    <nav>
        <a href="index.php">Home</a>
        <a href="boeken.php">Boeken</a>
        <a href="uploadboeken.php">Upload</a>
    </nav>
</header>

<!-- Zoekbalk -->
<div class="zoek-sectie">
    <h2>Vind jouw boek</h2>
    <form class="zoek-form" method="GET">
        <input type="text" name="zoek" placeholder="Zoek een boek..." value="<?php echo $zoekterm; ?>">
        <button type="submit">ZOEKEN</button>
    </form>
</div>

<!-- Boeken -->
<main>
    <div class="sectie-header">
        <h3>Alle boeken</h3>
        <span class="aantal-badge"><?php echo count($boeken); ?></span>
    </div>

    <div class="boeken-grid">
        <?php foreach ($boeken as $boek): ?>
            <?php if ($boek['foto']): ?>
            <a class="boek-kaart" href="boek.php?id=<?php echo $boek['id']; ?>">
                <img src="uploads/<?php echo $boek['foto']; ?>" alt="">
                <div class="boek-info">
                    <h4><?php echo $boek['titel']; ?></h4>
                    <p class="auteur"><?php echo $boek['auteur']; ?></p>
                </div>
                <div class="boek-footer-kaart">
                    <span class="boek-prijs">€ <?php echo number_format($boek['prijs'], 2, ',', '.'); ?></span>
                    <span class="bekijk-link">Bekijk</span>
                </div>
            </a>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
</main>

<!-- Footer -->
<footer>
    &copy; 2026 Copyright by <span>Aidan</span>
</footer>

</body>
</html>