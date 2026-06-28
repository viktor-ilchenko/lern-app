<?php
require_once '../includes/auth.php';
require_once '../config/db.php';

$questionId = (int)($_POST['question_id'] ?? 0);
$selectedAnswers = $_POST['answers'] ?? [];
$selectedAnswers = array_map('intval', $selectedAnswers);

$stmt = $pdo->prepare(
    'SELECT id, answer_text FROM answers WHERE question_id = ? AND is_correct = 1'
);
$stmt->execute([$questionId]);
$correctRows = $stmt->fetchAll(PDO::FETCH_ASSOC);

$correctAnswerIds = array_map('intval', array_column($correctRows, 'id'));
$correctAnswerTexts = array_column($correctRows, 'answer_text');

sort($selectedAnswers);
sort($correctAnswerIds);

$isCorrect = ($selectedAnswers === $correctAnswerIds);

if ($isCorrect) {
    $_SESSION['test']['score']++;
}

$_SESSION['test']['answers'][] = [
    'question_id' => $questionId,
    'selected_answers' => $selectedAnswers,
    'correct_answers' => $correctAnswerIds,
    'is_correct' => $isCorrect
];

$_SESSION['test']['current_index']++;

echo json_encode([
    'success' => true,
    'is_correct' => $isCorrect,
    'correct_answers' => $correctAnswerTexts,
    'is_finished' => $_SESSION['test']['current_index'] >= count($_SESSION['test']['question_ids'])
]);