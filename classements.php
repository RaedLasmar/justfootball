<?php
ini_set('memory_limit', '1024M');

// Clés API disponibles
$apiKeys = [
    '6ed7bb47154c42268637bbc475a2fafe',
    'adf99f90aa424ec4aabdbceb712d2301',
    '36fc0d0239ab4171b1485c8a451ca86a'
];

// Fonction pour choisir une clé API aléatoire ou tournante
function getApiKey($index) {
    global $apiKeys;
    return $apiKeys[$index % count($apiKeys)];
}

// Associations des noms de ligue avec les codes API
$ligues = [
    'premierleague' => ['code' => 'PL', 'nom' => 'Premier League'],
    'laliga' => ['code' => 'PD', 'nom' => 'La Liga'],
    'ligue1' => ['code' => 'FL1', 'nom' => 'Ligue 1'],
    'bundesliga' => ['code' => 'BL1', 'nom' => 'Bundesliga'],
    'seriea' => ['code' => 'SA', 'nom' => 'Serie A'],
    'liguedeschampions' => ['code' => '2001', 'nom' => 'Ligue des Champions']
];

// Tableau des logos des ligues
$logos = [
  "Premier League" => "img/PL_Logo.png",
  "La Liga" => "img/LaLiga_Logo.png",
  "Ligue des Champions" => "img/CL_Logo.png",
  "Bundesliga" => "img/Bundesliga_Logo.png",
  "Serie A" => "img/SerieA_Logo.png",
  "Ligue 1" => "img/Ligue1_Logo.png"
];

// Récupérer la ligue depuis l'URL
$ligueParam = $_GET['ligue'] ?? '';
$ligueParam = strtolower(preg_replace('/\s+/', '', $ligueParam)); // nettoyage

// Vérifier si la ligue est valide
if (!array_key_exists($ligueParam, $ligues)) {
    echo "<h2>Ligue inconnue.</h2>";
    exit;
}

$apiKey = getApiKey(0); // ici tu peux faire tourner l'index si tu veux
$code = $ligues[$ligueParam]['code'];
$nom = $ligues[$ligueParam]['nom'];
$logo = $logos[$nom] ?? ''; // Récupère le logo correspondant à la ligue

// Appel API Football Data
$url = "https://api.football-data.org/v4/competitions/$code/standings";

$ch = curl_init($url);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => ["X-Auth-Token: $apiKey"],
    CURLOPT_TIMEOUT => 10,
    CURLOPT_SSL_VERIFYPEER => true
]);

$response = curl_exec($ch);
curl_close($ch);

$data = json_decode($response, true);

// Vérifier la validité des données
if (!$data || !isset($data['standings'][0]['table'])) {
    echo "<h2>Impossible de récupérer le classement pour $nom.</h2>";
    exit;
}

$classement = $data['standings'][0]['table'];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Classement - <?= $nom ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<style>
.logo-club {
    height: 22px;
    width: 22px;
    object-fit: contain;
    vertical-align: middle;
    margin-right: 8px;
    border-radius: 2px;
}

</style>

<h1>🏆 Classement : 
    <?php if ($logo): ?>
        <img src="<?= $logo ?>" alt="<?= $nom ?>"  class="logo-pulsant">
    <?php endif; ?>
    <?= $nom ?>
</h1>

<table border="1" cellpadding="8" cellspacing="0">
    <thead>
        <tr>
            <th>Rang</th>
            <th>Équipe</th>
            <th>MJ</th>
            <th>G</th>
            <th>N</th>
            <th>P</th>
            <th>BP</th>
            <th>BC</th>
            <th>Diff</th>
            <th>Pts</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($classement as $team): ?>
            <tr>
                <td><?= $team['position'] ?></td>
                <td>
                    <img src="<?= $team['team']['crest'] ?>" alt="Logo <?= $team['team']['name'] ?>" class="logo-club">
                    <?= $team['team']['shortName'] ?? $team['team']['name'] ?>
                </td>
                <td><?= $team['playedGames'] ?></td>
                <td><?= $team['won'] ?></td>
                <td><?= $team['draw'] ?></td>
                <td><?= $team['lost'] ?></td>
                <td><?= $team['goalsFor'] ?></td>
                <td><?= $team['goalsAgainst'] ?></td>
                <td><?= $team['goalDifference'] ?></td>
                <td><strong><?= $team['points'] ?></strong></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<a href="index.php">← Retour aux matchs</a><br><br>

</body>
</html>
