<?php
require_once '../includes/auth.php';
require_once '../config/db.php';

if (!isset($_SESSION['test'])) {
    header('Location: start.php');
    exit;
}

$userId = $_SESSION['user_id'];
$test = $_SESSION['test'];

$totalQuestions = count($test['question_ids']);
$score = $test['score'];
$percentage = ($score / $totalQuestions) * 100;

try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare(
        'INSERT INTO test_results (user_id, score, total_questions, percentage)
         VALUES (?, ?, ?, ?)'
    );
    $stmt->execute([$userId, $score, $totalQuestions, $percentage]);

    $testResultId = $pdo->lastInsertId();

    foreach ($test['answers'] as $answer) {
        $selectedAnswerId = $answer['selected_answers'][0] ?? null;

        $stmt = $pdo->prepare(
            'INSERT INTO user_answers (test_result_id, question_id, selected_answer_id, is_correct)
             VALUES (?, ?, ?, ?)'
        );

        $stmt->execute([
            $testResultId,
            $answer['question_id'],
            $selectedAnswerId,
            $answer['is_correct'] ? 1 : 0
        ]);

        $stmt = $pdo->prepare(
            'INSERT INTO question_stats (user_id, question_id, correct_count, wrong_count, last_answered_at)
             VALUES (?, ?, ?, ?, NOW())
             ON DUPLICATE KEY UPDATE
                correct_count = correct_count + VALUES(correct_count),
                wrong_count = wrong_count + VALUES(wrong_count),
                last_answered_at = NOW()'
        );

        $stmt->execute([
            $userId,
            $answer['question_id'],
            $answer['is_correct'] ? 1 : 0,
            $answer['is_correct'] ? 0 : 1
        ]);
    }

    $pdo->commit();

    unset($_SESSION['test']);

} catch (PDOException $e) {
    $pdo->rollBack();
    die('Fehler beim Speichern des Testergebnisses.');
}
?>

<?php require_once '../includes/header.php'; ?>

<h1>Testergebnis</h1>

<p>
    Ergebnis:
    <strong><?php echo $score; ?> von <?php echo $totalQuestions; ?></strong>
</p>

<p>
    Prozent:
    <strong><?php echo round($percentage, 2); ?> %</strong>
</p>

<p>
    <a href="start.php">Neuen Test starten</a>
</p>

<p>
    <a href="../dashboard/index.php">Zurück zum Dashboard</a>
</p>

<?php require_once '../includes/footer.php'; ?>