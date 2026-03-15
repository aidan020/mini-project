<?php
require_once 'db.php';

// Boek toevoegen
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titel = $_POST['titel'];
    $auteur = $_POST['auteur'];
    $prijs = $_POST['prijs'];
    
    // Foto uploaden
    $foto = "";
    if ($_FILES['foto']['error'] == 0) {
        $foto = basename($_FILES['foto']['name']);
        move_uploaded_file($_FILES['foto']['tmp_name'], 'uploads/' . $foto);
    }
    
    // Database
    $stmt = $conn->prepare("INSERT INTO boeken (titel, auteur, prijs, foto) VALUES (?, ?, ?, ?)");
    $stmt->execute([$titel, $auteur, $prijs, $foto]);
    
    echo "<p style='color: green;'>Boek toegevoegd!</p>";
}

// Alle boeken ophalen
$boeken = $conn->query("SELECT * FROM boeken")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Boek Uploaden</title>
    <style>
        body { 
            font-family: Arial; 
            padding: 20px; 
            background: #0f0f13; 
            color: white; 
        }
        form { 
            background: #1a1a24; 
            padding: 20px; 
            border-radius: 10px; 
            max-width: 500px; 
            margin-bottom: 30px; 
        }
        input, button { 
            width: 100%; 
            padding: 10px; 
            margin: 10px 0; 
            border-radius: 5px; 
            border: 1px solid #444; 
            background: #1e1e2a; 
            color: white; 
        }
        button { 
            background: #a78bfa; 
            cursor: pointer; 
            font-weight: bold; 
        }
        table { 
            width: 100%; 
            background: #1a1a24; 
        }
        th, td { 
            padding: 10px; 
            border: 1px solid #444; 
        }
        th { 
            background: #a78bfa; 
        }
        img { 
            width: 50px; 
            height: 70px; 
        }
    </style>
</head>
<body>

<h1>📚 Boek Toevoegen</h1>

<!-- Formulier -->
<form method="POST" enctype="multipart/form-data">
    <label>Titel:</label>
    <input type="text" name="titel" required>
    
    <label>Auteur:</label>
    <input type="text" name="auteur" required>
    
    <label>Prijs (€):</label>
    <input type="number" step="0.01" name="prijs" required>
    
    <label>Foto:</label>
    <input type="file" name="foto" required>
    
    <button type="submit">Boek Toevoegen</button>
</form>

<!-- Tabel -->
<h2>Alle Boeken</h2>
<table>
    <tr>
        <th>ID</th>
        <th>Foto</th>
        <th>Titel</th>
        <th>Auteur</th>
        <th>Prijs</th>
    </tr>
    <?php foreach($boeken as $boek): ?>
    <tr>
        <td><?php echo $boek['id']; ?></td>
        <td>
            <?php if($boek['foto']): ?>
                <img src="uploads/<?php echo $boek['foto']; ?>" alt="">
            <?php else: ?>
                Geen foto
            <?php endif; ?>
        </td>
        <td><?php echo $boek['titel']; ?></td>
        <td><?php echo $boek['auteur']; ?></td>
        <td>€ <?php echo number_format($boek['prijs'], 2, ',', '.'); ?></td>
    </tr>
    <?php endforeach; ?>
</table>

<br>
<a href="index.php" style="color: #a78bfa;">← Terug naar home</a>

</body>
</html>