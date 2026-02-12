<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accueil - JustFootball</title>
    <style>
    body {
        font-family: Arial, sans-serif;
        background: linear-gradient(to right, #0f2027, #203a43, #2c5364);
        margin: 0;
        padding: 0;
        color: #fff;
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .container {
        background-color: #ffffff;
        color: #222;
        padding: 60px 50px;
        border-radius: 16px;
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.3);
        text-align: center;
        width: 90%;
        max-width: 550px;
    }

    h1 {
        font-size: 32px;
        margin-bottom: 40px;
        color: #111;
    }

    a.button {
        display: block;
        background-color: #007bff;
        color: #fff;
        text-decoration: none;
        padding: 18px 24px;
        margin: 16px 0;
        border-radius: 10px;
        font-size: 18px;
        font-weight: bold;
        transition: background-color 0.3s ease, transform 0.2s ease;
        box-shadow: 0 6px 20px rgba(0, 123, 255, 0.25);
    }

    a.button:hover {
        background-color: #0056b3;
        transform: translateY(-2px);
    }

    </style>
</head>
<body>
    <div class="container">
        <h1>Bienvenue sur JustFootball</h1>
        <a class="button" href="index.php">🏠 Page principale (Matchs)</a>
        <a class="button" href="quizz.php">🧠 Lancer un quiz</a>
        <a class="button" href="search_user.php">🔍 Rechercher un profil</a>
    </div>
</body>
</html>
