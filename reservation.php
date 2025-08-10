<?php
$host = 'localhost';
$dbname = 'tirraninodb';       
$username = 'root';        
$password = '';             

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $terrain   = $_POST['terrain'] ?? '';
    $duree     = $_POST['duree'] ?? '';
    $date      = $_POST['date'] ?? '';
    $heure     = $_POST['heure'] ?? '';
    $nom       = htmlspecialchars(trim($_POST['nom'] ?? ''));
    $telephone = htmlspecialchars(trim($_POST['telephone'] ?? ''));

    if ($terrain && $duree && $date && $heure && $nom && $telephone) {

        // ✅ Vérifier si la réservation existe déjà
        $check = $conn->prepare("SELECT * FROM reservations WHERE terrain = :terrain AND date_choisie = :date AND heure = :heure");
        $check->execute([
            ':terrain' => $terrain,
            ':date'    => $date,
            ':heure'   => $heure
        ]);

        if ($check->rowCount() > 0) {
            echo "<h2 style='color:red;text-align:center;'>❌ Ce terrain est déjà réservé pour la date et l'heure choisies.</h2>";
        } else {
            // ✅ Si pas de conflit, insérer la réservation
            $sql = "INSERT INTO reservations (terrain, duree, date_choisie, heure, nom, telephone)
                    VALUES (:terrain, :duree, :date_choisie, :heure, :nom, :telephone)";
            
            $stmt = $conn->prepare($sql);
            $stmt->execute([
                ':terrain'       => $terrain,
                ':duree'         => $duree,
                ':date_choisie'  => $date,
                ':heure'         => $heure,
                ':nom'           => $nom,
                ':telephone'     => $telephone
            ]);

            echo "<h2 style='color:green;text-align:center;'>✅ Réservation enregistrée avec succès !</h2>";
        }
    } else {
        echo "<h2 style='color:red;text-align:center;'>❗ Tous les champs sont obligatoires.</h2>";
    }
} else {
    echo "<h2 style='color:orange;text-align:center;'>⚠️ Méthode non autorisée.</h2>";
}
?>
