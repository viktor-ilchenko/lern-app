<?php
require_once '../includes/auth.php';
require_once '../config/db.php';

$stmt = $pdo->query(
    'SELECT 
        users.username,
        COUNT(test_results.id) AS total_tests,
        AVG(test_results.percentage) AS average_percentage,
        MAX(test_results.percentage) AS best_result
     FROM users
     JOIN test_results ON users.id = test_results.user_id
     GROUP BY users.id, users.username
     ORDER BY average_percentage DESC, best_result DESC'
);

$rankings = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php require_once '../includes/header.php'; ?>

<h1>Rangliste</h1>

<p>
    <a class="btn btn-secondary" href="../dashboard/index.php">← Zurück zum Dashboard</a>
</p>

<?php if (count($rankings) === 0): ?>
    <p>Es sind noch keine Testergebnisse vorhanden.</p>
<?php else: ?>

<table border="1" cellpadding="8" cellspacing="0">
    <thead>
        <tr>
            <th>Platz</th>
            <th>Benutzer</th>
            <th>Anzahl Tests</th>
            <th>Durchschnitt</th>
            <th>Bestes Ergebnis</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($rankings as $index => $ranking): ?>
            <tr>
                <td><?php echo $index + 1; ?></td>
                <td><?php echo htmlspecialchars($ranking['username']); ?></td>
                <td><?php echo htmlspecialchars($ranking['total_tests']); ?></td>
                <td><?php echo round($ranking['average_percentage'], 2); ?> %</td>
                <td><?php echo round($ranking['best_result'], 2); ?> %</td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php endif; ?>

 <?php require_once '../includes/footer.php'; ?>