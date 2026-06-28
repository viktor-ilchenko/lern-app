<?php
require_once '../includes/auth.php';
require_once '../config/db.php';

$userId = $_SESSION['user_id'];

$stmt = $pdo->prepare('SELECT COUNT(*) FROM test_results WHERE user_id = ?');
$stmt->execute([$userId]);
$totalTests = $stmt->fetchColumn();

$stmt = $pdo->prepare('SELECT AVG(percentage) FROM test_results WHERE user_id = ?');
$stmt->execute([$userId]);
$averagePercentage = $stmt->fetchColumn();

$stmt = $pdo->query('SELECT COUNT(*) FROM questions');
$totalQuestions = $stmt->fetchColumn();
?>

<?php require_once '../includes/header.php'; ?>

<h1>Dashboard</h1>

<p>Willkommen, <?php echo htmlspecialchars($_SESSION['username']); ?>!</p>
<p>Rolle: <?php echo htmlspecialchars($_SESSION['role']); ?></p>

<h2>Übersicht</h2>

<p>Anzahl der Fragen: <strong><?php echo $totalQuestions; ?></strong></p>

<p>Durchgeführte Tests: <strong><?php echo $totalTests; ?></strong></p>

<p>
    Durchschnittliches Ergebnis:
    <strong><?php echo $averagePercentage ? round($averagePercentage, 2) : 0; ?> %</strong>
</p>

<nav>
    <ul>
        <li><a href="../questions/list.php">Fragenpool</a></li>
        <li><a href="../tests/start.php">Test starten</a></li>
        <li><a href="../statistics/overview.php">Statistik</a></li>
        <li><a href="../statistics/ranking.php">Rangliste</a></li>
        <li><a href="../auth/logout.php">Abmelden</a></li>
    </ul>
</nav>

<?php require_once '../includes/footer.php'; ?>