<?php 
session_start();
?>
<?php
ini_set('memory_limit', '1024M');
// Clés API et compétitions suivies
$apiKeys = [
    '6ed7bb47154c42268637bbc475a2fafe',
    'adf99f90aa424ec4aabdbceb712d2301',
    '36fc0d0239ab4171b1485c8a451ca86a'
];

$competitions = [
    'PL' => 'Premier League',
    'PD' => 'La Liga',
    'FL1' => "Ligue1",
    'BL1' => "Bundesliga",
    'SA' => "Serie A",
    '2001' => 'Ligue des Champions'
];

$logos = [
  "Premier League" => "img/PL_Logo.png",
  "La Liga" => "img/LaLiga_Logo.png",
  "Ligue des Champions" => "img/CL_Logo.png",
  "Bundesliga" => "img/Bundesliga_Logo.png",
  "Serie A" => "img/SerieA_Logo.png",
  "Ligue1" => "img/Ligue1_Logo.png"
];

function getApiKey($index) {
    global $apiKeys;
    return $apiKeys[$index % count($apiKeys)];
}

$tzParis = new DateTimeZone('Europe/Paris');

if (!isset($_GET['date'])) {
    $today = (new DateTime('now', $tzParis))->format('Y-m-d');
    header("Location: ?date=$today");
    exit;
}

$selectedDate = $_GET['date'];
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $selectedDate)) {
    $selectedDate = date('Y-m-d');
}

$jours = [];
$start = new DateTime('2024-08-01');
$end = new DateTime('2025-06-30');
$today = date('Y-m-d');

while ($start <= $end) {
    $dateStr = $start->format('Y-m-d');
    $jours[] = [
        'label' => strtoupper(strftime('%a', $start->getTimestamp())),
        'date' => $dateStr,
        'affichage' => $start->format('d M'),
        'est_aujourdhui' => $dateStr === $today
    ];
    $start->modify('+1 day');
}

function getMatchesForDate($competitionCode, $date, $apiKey) {
    $url = "https://api.football-data.org/v4/competitions/$competitionCode/matches?status=SCHEDULED,FINISHED,IN_PLAY&dateFrom=$date&dateTo=$date";

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => ["X-Auth-Token: $apiKey"],
        CURLOPT_TIMEOUT => 10,
        CURLOPT_SSL_VERIFYPEER => true
    ]);

    $response = curl_exec($ch);
    curl_close($ch);

    return json_decode($response, true);
}

$matchesByCompetition = [];
$apiIndex = 0;

foreach ($competitions as $code => $nomComp) {
    $apiKey = getApiKey($apiIndex);
    $data = getMatchesForDate($code, $selectedDate, $apiKey);
    $apiIndex++;

    if ($data && isset($data['matches'])) {
        foreach ($data['matches'] as $match) {
            $dt = new DateTime($match['utcDate']);
            $dt->setTimezone($tzParis);

            $now = new DateTime('now', $tzParis);
            $diffMin = floor(($now->getTimestamp() - $dt->getTimestamp()) / 60);

            if ($match['status'] === 'IN_PLAY') {
                if ($diffMin >= 45 && $diffMin <= 60) {
                    $heure = "⏸️ Mi-temps";
                } else {
                    $heure = "🔴 {$diffMin}'";
                }
            } else {
                $heure = $dt->format('H:i');
            }

            $home = $match['homeTeam']['shortName'] ?? $match['homeTeam']['name'];
            $away = $match['awayTeam']['shortName'] ?? $match['awayTeam']['name'];
            $statut = $match['status'];
            $scoreHome = $match['score']['fullTime']['home'] ?? '';
            $scoreAway = $match['score']['fullTime']['away'] ?? '';
            $score = '';
            if ($statut === 'FINISHED' || $statut === 'IN_PLAY') {
                $score = "$scoreHome - $scoreAway";
            }

            $homeLogo = $match['homeTeam']['crest'] ?? '';
            $awayLogo = $match['awayTeam']['crest'] ?? '';

            $matchesByCompetition[$nomComp][] = [
                'id' => $match['id'],
                'heure' => $heure,
                'home' => $home,
                'away' => $away,
                'statut' => $statut,
                'score' => $score,
                'home_logo' => $homeLogo,
                'away_logo' => $awayLogo
            ];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>JustFootball</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<style>
  .team-logo-small {
    height: 30px;
    width: 30px;
    object-fit: contain;
    vertical-align: middle;
    margin: 0 6px;
}

</style>
<div class="connexion-header">
    <?php if (isset($_SESSION['user_id'])): ?>
        <a href="auth/logout.php" class="connexion-btn">Déconnexion</a>
    <?php else: ?>
        <a href="auth/login.php" class="connexion-btn">Connexion</a>
        <a href="auth/signup.php" class="connexion-btn">Inscription</a>
    <?php endif; ?>
</div>


<h1>📅 Matchs of <?= strftime('%A %d %B %Y', strtotime($selectedDate)) ?></h1>

<div style="text-align: center; margin: 20px 0;">
  <label for="calendrier" style="cursor: pointer; font-size: 1.2em;">🗓️ Choisir une date :</label><br>
  <input type="date" id="calendrier" name="calendrier" value="<?= $selectedDate ?>" style="margin-top: 8px; padding: 6px 12px; border-radius: 6px; border: none; font-size: 1em;">
</div>

<div class="day-nav" id="day-nav" data-selected-date="<?= $selectedDate ?>">
  <?php foreach ($jours as $j): ?>
    <div id="jour-<?= $j['date'] ?>" class="day-item <?= ($j['date'] === $selectedDate) ? 'selected' : '' ?>">
      <a href="?date=<?= $j['date'] ?>">
        <?= $j['label'] ?><br>
        <span class="date"><?= $j['affichage'] ?></span>
      </a>
    </div>
  <?php endforeach; ?>
</div>

<?php if (!empty($matchesByCompetition)): ?>
  <?php foreach ($matchesByCompetition as $competitionName => $matches): ?>
  <h2 class="competition-title" style="display: flex; align-items: center; gap: 10px;">
    <a href="classements.php?ligue=<?= strtolower(str_replace(' ', '', $competitionName)) ?>">
      <img src="<?= $logos[$competitionName] ?? 'urlpardefault' ?>" alt="<?= $competitionName ?>" class="logo-pulsant">
      <span style="font-size: 1.5em;"><?= $competitionName ?></span>
    </a>
  </h2>

  <?php foreach ($matches as $m): ?>
    <a href="match.php?id=<?= $m['id'] ?>" class="match-link" style="color: inherit; text-decoration: none;">
      <div class="match">
        <div class="match-info">
          <?php if ($m['statut'] !== 'FINISHED' && $m['statut'] !== 'IN_PLAY'): ?>
            <img src="<?= $m['home_logo'] ?>" alt="<?= $m['home'] ?>" class="team-logo-small">
            <?= $m['home'] ?>
            <span><?= $m['heure'] ?></span>
            <?= $m['away'] ?>
            <img src="<?= $m['away_logo'] ?>" alt="<?= $m['away'] ?>" class="team-logo-small">
            <?php else: ?>
            <img src="<?= $m['home_logo'] ?>" alt="<?= $m['home'] ?>" class="team-logo-small">
            <?= $m['home'] ?>
            <strong><?= $m['score'] ?></strong>
            <?= $m['away'] ?>
            <img src="<?= $m['away_logo'] ?>" alt="<?= $m['away'] ?>" class="team-logo-small">
            <span class="statut <?= $m['statut'] ?>">(<?= $m['statut'] ?>)</span>
          <?php endif; ?>
        </div>
      </div>
    </a>
  <?php endforeach; ?>
<?php endforeach; ?>

<?php else: ?>
  <p style="text-align: center; color: #999;">Aucun match trouvé pour ce jour.</p>
<?php endif; ?>

<section class="video-section" >
  <video id="videoPlayer" width="320" height="240" autoplay muted >
      <source src="Video/video-1.mp4" type="video/mp4">
      Votre navigateur ne supporte pas la vidéo.
  </video>
</section>

<script src="js/script.js"></script>
<script>
    const videoPlayer = document.getElementById("videoPlayer");
    const videoSources = [
        "Video/video-1.mp4",
        "Video/video-2.mp4",
        "Video/video-3.mp4"
    ];

    let index = 0;

    videoPlayer.addEventListener("ended", function () {
        index = (index + 1) % videoSources.length;
        videoPlayer.src = videoSources[index];
        videoPlayer.play();
    });

    document.getElementById('calendrier').addEventListener('change', function () {
        window.location.href = "?date=" + this.value ;
    });

    // 🔊 Activation du son au clic sur la vidéo
    videoPlayer.addEventListener("click", function () {
        videoPlayer.muted = !videoPlayer.muted;
        videoPlayer.play(); // Rejouer au cas où le navigateur le suspend
    });
</script>

</body>
</html>
