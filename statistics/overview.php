<?php
require_once '../includes/auth.php';
require_once '../config/db.php';

$userId = $_SESSION['user_id'];

$stmt = $pdo->prepare(
    'SELECT COUNT(*) FROM test_results WHERE user_id = ?'
);
$stmt->execute([$userId]);
$totalTests = $stmt->fetchColumn();

$stmt = $pdo->prepare(
    'SELECT AVG(percentage) FROM test_results WHERE user_id = ?'
);
$stmt->execute([$userId]);
$averagePercentage = $stmt->fetchColumn();

$stmt = $pdo->prepare(
    'SELECT * FROM test_results
     WHERE user_id = ?
     ORDER BY created_at DESC
     LIMIT 10'
);
$stmt->execute([$userId]);
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php require_once '../includes/header.php'; ?>

<h1>Statistik</h1>

<p>
    <a class="btn btn-secondary" href="../dashboard/index.php">← Zurück zum Dashboard</a>
</p>

<p>
    Anzahl der Tests:
    <strong><?php echo $totalTests; ?></strong>
</p>

<p>
    Durchschnittliches Ergebnis:
    <strong><?php echo round($averagePercentage, 2); ?> %</strong>
</p>

<h2>Letzte Testergebnisse</h2>

<?php if (count($results) === 0): ?>
    <p>Es sind noch keine Testergebnisse vorhanden.</p>
<?php else: ?>

<table border="1" cellpadding="8" cellspacing="0">
    <thead>
        <tr>
            <th>Datum</th>
            <th>Punkte</th>
            <th>Fragen</th>
            <th>Prozent</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($results as $result): ?>
            <tr>
                <td><?php echo htmlspecialchars($result['created_at']); ?></td>
                <td><?php echo htmlspecialchars($result['score']); ?></td>
                <td><?php echo htmlspecialchars($result['total_questions']); ?></td>
                <td><?php echo round($result['percentage'], 2); ?> %</td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>