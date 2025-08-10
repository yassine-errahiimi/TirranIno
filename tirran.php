
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TiranIno.ma - Réservation d'autocar</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
        }

        /* Header Styles */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 2rem;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
        }

        .logo {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }

        .logo-text {
            font-size: 1.8rem;
            font-weight: bold;
            color: #2eb542;
            
        }

        .logo-subtitle {
            font-size: 0,9rem;
            margin-left: 12px;
            color: #666;
            margin-top: -0.1rem;
            font-family: Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .language-btn, .connect-btn {
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .language-btn {
            background: #f8f9fa;
            color: #666;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .connect-btn {
            background: #2c3e50;
            color: white;
        }

        .connect-btn:hover {
            background: #34495e;
            transform: translateY(-2px);
        }

        
        /* Hero Section */
        .hero {
            padding: 3rem 2rem;
            position: relative;
            overflow: hidden;
        }

        .hero-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            align-items: center;
        }

        .hero-text h1 {
            font-size: 3rem;
            font-weight: 800;
            color: #2c3e50;
            line-height: 1.2;
            margin-bottom: 1rem;
        }

        .hero-text .highlight {
            color: #2eb542;
            display: block;
        }

        .hero-description {
            font-size: 1.1rem;
            color: #666;
            line-height: 1.6;
            margin-bottom: 2rem;
        }

        .hero-description strong {
            color: #2c3e50;
        }

        /* Hero Visual */
        .hero-visual {
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .football-container {
            position: relative;
            z-index: 2;
        }

        .football-field {
            width: 400px;
            height: 250px;
            background: linear-gradient(135deg, #228B22, #32CD32);
            border-radius: 15px;
            position: relative;
            box-shadow: 0 15px 40px rgba(34, 139, 34, 0.3);
            animation: float 3s ease-in-out infinite;
            border: 3px solid #FFFFFF;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }

        .field-lines {
            position: absolute;
            inset: 0;
            border-radius: 12px;
        }

        .center-circle {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 80px;
            height: 80px;
            border: 2px solid #FFFFFF;
            border-radius: 50%;
        }

        .center-circle::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 6px;
            height: 6px;
            background: #FFFFFF;
            border-radius: 50%;
        }

        .penalty-area {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 60px;
            height: 120px;
            border: 2px solid #FFFFFF;
            border-radius: 5px;
        }

        .penalty-area.left {
            left: 0;
            border-left: none;
            border-top-left-radius: 0;
            border-bottom-left-radius: 0;
        }

        .penalty-area.right {
            right: 0;
            border-right: none;
            border-top-right-radius: 0;
            border-bottom-right-radius: 0;
        }

        .goal {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 20px;
            height: 60px;
            background: rgba(255, 255, 255, 0.1);
            border: 2px solid #FFFFFF;
        }

        .goal.left {
            left: -20px;
            border-right: none;
            border-radius: 10px 0 0 10px;
        }

        .goal.right {
            right: -20px;
            border-left: none;
            border-radius: 0 10px 10px 0;
        }

        .football-ball {
            position: absolute;
            top: 60%;
            right: 30%;
            width: 40px;
            height: 40px;
            background: #FFFFFF;
            border-radius: 50%;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
            animation: bounce 2s ease-in-out infinite;
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0px) scale(1); }
            50% { transform: translateY(-15px) scale(1.1); }
        }

        .ball-pattern {
            position: absolute;
            inset: 3px;
            border-radius: 50%;
            background: radial-gradient(circle at 30% 30%, #000 8px, transparent 8px),
                        radial-gradient(circle at 70% 30%, #000 6px, transparent 6px),
                        radial-gradient(circle at 50% 70%, #000 7px, transparent 7px);
        }

        .background-elements {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 500px;
            height: 300px;
            z-index: 1;
        }

        .mosque {
            position: absolute;
            top: -50px;
            right: -100px;
            width: 150px;
            height: 100px;
            background: #d4af37;
            clip-path: polygon(50% 0%, 0% 100%, 100% 100%);
            opacity: 0.3;
        }
      

   

        /* Responsive Design */
        @media (max-width: 768px) {
            .header {
                padding: 1rem;
                flex-wrap: wrap;
                gap: 1rem;
            }

            .logo-text {
                font-size: 1.5rem;
            }

            .hero-content {
                grid-template-columns: 1fr;
                gap: 2rem;
                text-align: center;
            }

            .hero-text h1 {
                font-size: 2.2rem;
            }

            .football-field {
                width: 300px;
                height: 188px;
            }

            .football-ball {
                width: 30px;
                height: 30px;
            }

            .form-row {
                grid-template-columns: 1fr;
            }

            .booking-form {
                padding: 1.5rem;
                margin: 2rem 1rem;
            }

            .hero {
                padding: 2rem 1rem;
            }
        }

        @media (max-width: 480px) {
            .hero-text h1 {
                font-size: 1.8rem;
            }

            .football-field {
                width: 250px;
                height: 156px;
            }

            .football-ball {
                width: 25px;
                height: 25px;
            }

            .center-circle {
                width: 60px;
                height: 60px;
            }

            .penalty-area {
                width: 45px;
                height: 90px;
            }

            .form-input, .search-btn {
                padding: 0.8rem;
            }
        }

        /* Animations */
        .hero-text {
            animation: slideInLeft 0.8s ease-out;
        }

        .hero-visual {
            animation: slideInRight 0.8s ease-out;
        }

        .booking-form {
            animation: slideInUp 1s ease-out 0.3s both;
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }

        }
       
       
        .featured-btn {
            background: linear-gradient(45deg, #00c853, #00c853);
        }

        .featured-btn:hover {
            box-shadow: 0 8px 25px rgba(255, 123, 44, 0.3);
        }
        /* STYLE POUR FORMULAIRE DE RÉSERVATION */

form {
    max-width: 600px;
    margin: 50px auto;
    background: white;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

form h2 {
    text-align: center;
    margin-bottom: 20px;
    color: #2c3e50;
}

label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #333;
}

input[type="text"],
input[type="tel"],
input[type="date"],
input[type="time"],
select {
    width: 100%;
    padding: 12px 14px;
    margin-bottom: 20px;
    border: 1px solid #ccc;
    border-radius: 10px;
    font-size: 16px;
    transition: 0.3s ease;
}

input:focus,
select:focus {
    border-color: #2eb542;
    outline: none;
    box-shadow: 0 0 5px rgba(46, 181, 66, 0.4);
}

input[type="submit"] {
    background-color: #2eb542;
    color: white;
    padding: 14px;
    width: 100%;
    border: none;
    border-radius: 10px;
    font-size: 18px;
    font-weight: bold;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

input[type="submit"]:hover {
    background-color: #239737;
}

@media (max-width: 500px) {
    form {
        padding: 20px;
        margin: 20px;
    }

    input[type="submit"] {
        font-size: 16px;
    }
}

       
  

    </style>
    
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="logo">
            <div class="logo-text">TiranIno.ma</div>
            <div class="logo-subtitle">حجز التيران وانت فدارك</div>
        </div>
        <div class="header-actions">
            <button class="connect-btn" onclick="goToLogin()">Se connecter</button>
            <div class="flag"></div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <div class="hero-text">
                <h1>
                    Réservez vos terrains de football
                    <span class="highlight">en moins de 2 minutes</span>
                </h1>
                <p class="hero-description">
                    Avec <strong>TiranIno.ma</strong>, accédez à <strong>100+ opérateurs</strong>, profitez des meilleurs prix, et payez facilement en ligne ou en cash.
                </p>
            </div>
            <div class="hero-visual">
                <div class="background-elements">
                    <div class="mosque"></div>
                    <div class="coastal-scene"></div>
                </div>
                <div class="football-container">
                    <div class="football-field">
                        <div class="field-lines">
                            <div class="center-circle"></div>
                            <div class="penalty-area left"></div>
                            <div class="penalty-area right"></div>
                            <div class="goal left"></div>
                            <div class="goal right"></div>
                        </div>
                        <div class="football-ball">
                            <div class="ball-pattern"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
       
        <form action="reservation.php" method="post">
            <label for="terrain">Terrain:</label><br>
            <select name="terrain" id="terrain" required>
                <option value="A">Terrain A</option>
                <option value="B">Terrain B</option>
                <option value="C">Terrain C</option>
            </select><br><br>
        
            <label for="duree">Durée:</label><br>
            <select name="duree" id="duree" required>
                <option value="1h">1 heure</option>
                <option value="2h">2 heures</option>
            </select><br><br>
        
            <label for="date">Date:</label><br>
            <input type="date" name="date" id="date" required><br><br>
        
            <label for="heure">Heure:</label><br>
            <input type="time" name="heure" id="heure" required><br><br>
        
            <label for="nom">Nom complet:</label><br>
            <input type="text" name="nom" id="nom" required><br><br>
        
            <label for="telephone">Téléphone:</label><br>
            <input type="tel" name="telephone" id="telephone" required><br><br>
        
            <input type="submit" value="Confirmer la Réservation">
        </form>
        <script>
function goToLogin() {
    window.location.href = "login.php"; // ← change l'URL ici selon ta page cible
}
</script>