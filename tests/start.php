<?php
require_once '../includes/auth.php';
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $questionCount = (int)($_POST['question_count'] ?? 5);

    $stmt = $pdo->prepare(
    'SELECT q.id
     FROM questions q
     LEFT JOIN question_stats qs
        ON q.id = qs.question_id
        AND qs.user_id = ?
     ORDER BY
        COALESCE(qs.wrong_count, 0) DESC,
        COALESCE(qs.correct_count, 0) ASC,
        RAND()
     LIMIT ' . $questionCount
);

$stmt->execute([$_SESSION['user_id']]);

    $questionIds = $stmt->fetchAll(PDO::FETCH_COLUMN);

    if (count($questionIds) === 0) {
        die('Es sind keine Fragen vorhanden.');
    }

    $_SESSION['test'] = [
        'question_ids' => $questionIds,
        'current_index' => 0,
        'score' => 0,
        'answers' => []
    ];

    header('Location: question.php');
    exit;
}
?>

<?php require_once '../includes/header.php'; ?>

<h1>Test starten</h1>

<p>
    <a class="btn btn-secondary" href="../dashboard/index.php">← Zurück zum Dashboard</a>
</p>

<form method="post">

    <label>Anzahl der Fragen:</label><br>
    <select name="question_count">
        <option value="5">5 Fragen</option>
        <option value="10" selected>10 Fragen</option>
        <option value="20">20 Fragen</option>
    </select>

    <br><br>

    <button type="submit">Test starten</button>

</form>

<?php require_once '../includes/footer.php'; ?>