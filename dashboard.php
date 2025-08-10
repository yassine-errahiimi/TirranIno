
</body>
</html>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Réservation de Terrain</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            color: #333;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .header h1 {
            font-size: 2.5em;
            color: #2c3e50;
            margin-bottom: 10px;
            text-align: center;
            background: linear-gradient(45deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        body {
        font-family: 'Segoe UI', sans-serif;
        background-color: #f5f7fa;
        margin: 0;
        padding: 20px;
    }

    h2 {
        text-align: center;
        color: #333;
        margin-bottom: 20px;
    }

    table {
        width: 95%;
        margin: auto;
        border-collapse: collapse;
        background-color: white;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        border-radius: 8px;
        overflow: hidden;
    }

    th, td {
        padding: 12px 15px;
        text-align: center;
        border-bottom: 1px solid #eee;
    }

    th {
        background-color: #007BFF;
        color: white;
        font-weight: 600;
        text-transform: uppercase;
    }

    tr:hover {
        background-color: #f1f1f1;
    }

    .confirmée {
        background-color: #d4edda;
        color: #155724;
    }

    .annulée {
        background-color: #f8d7da;
        color: #721c24;
    }

    .en_attente {
        background-color: #fff3cd;
        color: #856404;
    }

    select {
        padding: 6px 8px;
        border-radius: 4px;
        border: 1px solid #ccc;
        font-size: 14px;
    }

    button {
        padding: 6px 10px;
        font-size: 14px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
    }

    button[type="submit"] {
        background-color: #28a745;
        color: white;
        margin-left: 5px;
    }

    .btn-supprimer {
        background-color: #dc3545;
        color: white;
    }

    form {
        display: inline-block;
    }

        .header p {
            text-align: center;
            color: #666;
            font-size: 1.1em;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #667eea, #764ba2);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }

        .stat-number {
            font-size: 2.5em;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 10px;
        }

        .stat-label {
            color: #666;
            font-size: 1.1em;
            margin-bottom: 5px;
        }

        .stat-change {
            font-size: 0.9em;
            color: #27ae60;
        }

        .dashboard-content {
            display: grid;
            grid-template-columns: 1fr 400px;
            gap: 30px;
            margin-bottom: 40px;
        }

        .main-content {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .sidebar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .section-title {
            font-size: 1.8em;
            color: #2c3e50;
            margin-bottom: 25px;
            padding-bottom: 10px;
            border-bottom: 3px solid #667eea;
        }

        .reservation-form {
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: 500;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 1em;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.8);
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .btn {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 25px;
            font-size: 1em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
        }

        .reservations-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .reservations-table th,
        .reservations-table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #e0e0e0;
        }

        .reservations-table th {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .reservations-table tr:hover {
            background: rgba(102, 126, 234, 0.05);
        }

        .status {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85em;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status.confirmed {
            background: #d4edda;
            color: #155724;
        }

        .status.pending {
            background: #fff3cd;
            color: #856404;
        }

        .status.cancelled {
            background: #f8d7da;
            color: #721c24;
        }

        .calendar {
            background: rgba(102, 126, 234, 0.1);
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 25px;
        }

        .calendar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .calendar-title {
            font-size: 1.3em;
            font-weight: 600;
            color: #2c3e50;
        }

        .calendar-nav {
            display: flex;
            gap: 10px;
        }

        .calendar-nav button {
            background: rgba(255, 255, 255, 0.8);
            border: none;
            padding: 8px 12px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .calendar-nav button:hover {
            background: white;
            transform: translateY(-1px);
        }

        .calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 5px;
            margin-top: 15px;
        }

        .calendar-day {
            padding: 10px;
            text-align: center;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.5);
        }

        .calendar-day:hover {
            background: white;
            transform: scale(1.05);
        }

        .calendar-day.reserved {
            background: #667eea;
            color: white;
        }

        .quick-stats {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 25px;
        }

        .quick-stat {
            background: rgba(102, 126, 234, 0.1);
            padding: 15px;
            border-radius: 10px;
            text-align: center;
        }

        .quick-stat-number {
            font-size: 1.5em;
            font-weight: bold;
            color: #2c3e50;
        }

        .quick-stat-label {
            color: #666;
            font-size: 0.9em;
        }

        @media (max-width: 1024px) {
            .dashboard-content {
                grid-template-columns: 1fr;
            }
            
            .stats-grid {
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            }
        }

        @media (max-width: 768px) {
            .container {
                padding: 10px;
            }
            
            .header h1 {
                font-size: 2em;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .reservations-table {
                font-size: 0.9em;
            }
        }
    </style>
</head>
<body>
   
        <div class="dashboard-content">
            <div class="main-content">
                <h2 class="section-title">Réservations Récentes</h2>
                
<?php

try {
    $pdo = new PDO("mysql:host=localhost;dbname=tirraninodb", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Suppression
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['delete_id'])) {
        $id = $_POST['delete_id'];
        $stmt = $pdo->prepare("DELETE FROM reservations WHERE id = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
    }

    // Modification du statut
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['update_id']) && isset($_POST['statut'])) {
        $id = $_POST['update_id'];
        $statut = $_POST['statut'];
        $stmt = $pdo->prepare("UPDATE reservations SET statut = :statut WHERE id = :id");
        $stmt->bindParam(':statut', $statut);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
    }

    // Affichage
    $stmt = $pdo->prepare("SELECT * FROM reservations");
    $stmt->execute();
    $clients = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (count($clients) > 0) {
        echo "<table class=reservations-table>";
        echo "<tr><th>ID</th><th>Terrain</th><th>Durée</th><th>Date choisie</th><th>Nom</th><th>Heure</th><th>Créé le</th><th>Téléphone</th><th>Statut</th><th>Action</th></tr>";

        foreach ($clients as $client) {
            $statutClass = str_replace(" ", "_", $client['statut'] ?? "en_attente"); // si colonne manquante

            echo "<tr class='$statutClass'>";
            echo "<td>" . htmlspecialchars($client['id']) . "</td>";
            echo "<td>" . htmlspecialchars($client['terrain']) . "</td>";
            echo "<td>" . htmlspecialchars($client['duree']) . "</td>";
            echo "<td>" . htmlspecialchars($client['date_choisie']) . "</td>";
            echo "<td>" . htmlspecialchars($client['nom']) . "</td>";
            echo "<td>" . htmlspecialchars($client['heure']) . "</td>";
            echo "<td>" . htmlspecialchars($client['created_at']) . "</td>";
            echo "<td>" . htmlspecialchars($client['telephone']) . "</td>";

            // Formulaire de statut + suppression
            echo "<td>
                    <form method='post' style='display:inline;'>
                        <input type='hidden' name='update_id' value='" . $client['id'] . "'>
                        <select name='statut'>
                            <option value='en attente'" . (($client['statut'] ?? '') === 'en attente' ? ' selected' : '') . ">En attente</option>
                            <option value='confirmée'" . (($client['statut'] ?? '') === 'confirmée' ? ' selected' : '') . ">Confirmée</option>
                            <option value='annulée'" . (($client['statut'] ?? '') === 'annulée' ? ' selected' : '') . ">Annulée</option>
                        </select>
                        <button type='submit' style='margin-left:5px;'>✔</button>
                    </form>
                  </td>";

            echo "<td>
                    <form method='post' onsubmit='return confirm(\"Supprimer cette réservation ?\")'>
                        <input type='hidden' name='delete_id' value='" . $client['id'] . "'>
                        <button type='submit' style='background:red;color:white;'>Supprimer</button>
                    </form>
                  </td>";
            echo "</tr>";
        }

        echo "</table>";
    } else {
        echo "<p style='text-align:center;'>Aucune réservation trouvée.</p>";
    }

} catch (PDOException $e) {
    echo "<p style='color:red; text-align:center;'>Erreur : " . $e->getMessage() . "</p>";
}
?>
            </div>

            <div class="sidebar">
                <h3 class="section-title">Nouvelle Réservation</h3>
                <form class="reservation-form">
                    <div class="form-group">
                        <label for="client">Nom du client</label>
                        <input type="text" id="client" name="client" placeholder="Nom complet" required>
                    </div>
                    <div class="form-group">
                        <label for="terrain">Terrain</label>
                        <select id="terrain" name="terrain" required>
                            <option value="">Sélectionner un terrain</option>
                            <option value="A">Terrain A - Football</option>
                            <option value="B">Terrain B - Basketball</option>
                            <option value="C">Terrain C - Tennis</option>
                            <option value="D">Terrain D - Volleyball</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="date">Date</label>
                        <input type="date" id="date" name="date" required>
                    </div>
                    <div class="form-group">
                        <label for="heure">Heure de début</label>
                        <input type="time" id="heure" name="heure" required>
                    </div>
                    <div class="form-group">
                        <label for="duree">Durée (heures)</label>
                        <select id="duree" name="duree" required>
                            <option value="1">1 heure</option>
                            <option value="2">2 heures</option>
                            <option value="3">3 heures</option>
                            <option value="4">4 heures</option>
                        </select>
                    </div>
                    <button type="submit" class="btn">Créer la réservation</button>
                </form>

                <div class="calendar">
                    <div class="calendar-header">
                        <div class="calendar-title">Juin 2025</div>
                        <div class="calendar-nav">
                            <button>‹</button>
                            <button>›</button>
                        </div>
                    </div>
                    <div class="calendar-grid">
                        <div class="calendar-day">L</div>
                        <div class="calendar-day">M</div>
                        <div class="calendar-day">M</div>
                        <div class="calendar-day">J</div>
                        <div class="calendar-day">V</div>
                        <div class="calendar-day">S</div>
                        <div class="calendar-day">D</div>
                        <div class="calendar-day">23</div>
                        <div class="calendar-day">24</div>
                        <div class="calendar-day reserved">25</div>
                        <div class="calendar-day reserved">26</div>
                        <div class="calendar-day">27</div>
                        <div class="calendar-day">28</div>
                        <div class="calendar-day">29</div>
                        <div class="calendar-day">30</div>
                    </div>
                </div>

                <div class="quick-stats">
                    <div class="quick-stat">
                        <div class="quick-stat-number">5</div>
                        <div class="quick-stat-label">Aujourd'hui</div>
                    </div>
                    <div class="quick-stat">
                        <div class="quick-stat-number">12</div>
                        <div class="quick-stat-label">Cette semaine</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Animation des cartes de statistiques
        const statCards = document.querySelectorAll('.stat-card');
        statCards.forEach((card, index) => {
            card.style.animationDelay = `${index * 0.1}s`;
            card.style.animation = 'fadeInUp 0.6s ease forwards';
        });

        // Gestion du formulaire de réservation
        const form = document.querySelector('.reservation-form');
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Récupération des données du formulaire
            const formData = new FormData(form);
            const reservation = {
                client: formData.get('client'),
                terrain: formData.get('terrain'),
                date: formData.get('date'),
                heure: formData.get('heure'),
                duree: formData.get('duree')
            };
            
            // Simulation d'ajout de réservation
            alert(`Réservation créée pour ${reservation.client} le ${reservation.date} à ${reservation.heure}`);
            form.reset();
        });

        // Gestion du calendrier
        const calendarDays = document.querySelectorAll('.calendar-day');
        calendarDays.forEach(day => {
            if (day.textContent && !isNaN(day.textContent)) {
                day.addEventListener('click', function() {
                    // Réinitialiser les sélections
                    calendarDays.forEach(d => d.classList.remove('selected'));
                    // Sélectionner le jour cliqué
                    this.classList.add('selected');
                    
                    // Mettre à jour le champ date du formulaire
                    const dateInput = document.getElementById('date');
                    const selectedDate = new Date(2025, 5, parseInt(this.textContent)); // Juin 2025
                    dateInput.value = selectedDate.toISOString().split('T')[0];
                });
            }
        });

        // Effet de hover sur les lignes du tableau
        const tableRows = document.querySelectorAll('.reservations-table tbody tr');
        tableRows.forEach(row => {
            row.addEventListener('mouseenter', function() {
                this.style.transform = 'scale(1.02)';
                this.style.transition = 'transform 0.2s ease';
            });
            
            row.addEventListener('mouseleave', function() {
                this.style.transform = 'scale(1)';
            });
        });

        // Animations CSS additionnelles
        const style = document.createElement('style');
        style.textContent = `
            @keyframes fadeInUp {
                from {
                    opacity: 0;
                    transform: translateY(30px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
            
            .calendar-day.selected {
                background: #764ba2 !important;
                color: white;
                transform: scale(1.1);
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>
