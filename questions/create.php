<?php
require_once '../includes/auth.php';
require_once '../config/db.php';

if ($_SESSION['role'] !== 'admin') {
    die('Kein Zugriff. Diese Seite ist nur für Administratoren.');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $questionText = trim($_POST['question_text'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $difficulty = $_POST['difficulty'] ?? 'mittel';
    $answers = $_POST['answers'] ?? [];
    $correctAnswers = $_POST['correct_answers'] ?? [];

    if ($questionText === '' || $category === '') {
        $error = 'Bitte Frage und Kategorie ausfüllen.';
    } elseif (count(array_filter($answers)) < 2) {
        $error = 'Bitte mindestens zwei Antwortmöglichkeiten eingeben.';
    } elseif (empty($correctAnswers)) {
    $error = 'Bitte mindestens eine richtige Antwort auswählen.';
} else {
        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare(
                'INSERT INTO questions (question_text, category, difficulty) VALUES (?, ?, ?)'
            );
            $stmt->execute([$questionText, $category, $difficulty]);

            $questionId = $pdo->lastInsertId();

            $stmtAnswer = $pdo->prepare(
                'INSERT INTO answers (question_id, answer_text, is_correct) VALUES (?, ?, ?)'
            );

            foreach ($answers as $index => $answerText) {
                $answerText = trim($answerText);

                if ($answerText !== '') {
                    $isCorrect = in_array($index, $correctAnswers) ? 1 : 0;
                    $stmtAnswer->execute([$questionId, $answerText, $isCorrect]);
                }
            }

            $pdo->commit();

            $success = 'Frage wurde erfolgreich gespeichert.';
        } catch (PDOException $e) {
            $pdo->rollBack();
            $error = 'Fehler beim Speichern der Frage.';
        }
    }
}
?>

<?php require_once '../includes/header.php'; ?>

<h1>Neue Frage hinzufügen</h1>

<p>
    <a class="btn btn-secondary" href="list.php">← Zurück zum Fragenpool</a>
</p>

<?php if ($error): ?>
    <p style="color: red;"><?php echo htmlspecialchars($error); ?></p>
<?php endif; ?>

<?php if ($success): ?>
    <p style="color: green;"><?php echo htmlspecialchars($success); ?></p>
<?php endif; ?>

<form method="post">
    <label>Frage:</label><br>
    <textarea name="question_text" rows="4" cols="60" required></textarea><br><br>

    <label>Kategorie:</label><br>
    <input type="text" name="category" required><br><br>

    <label>Schwierigkeit:</label><br>
    <select name="difficulty">
        <option value="einfach">Einfach</option>
        <option value="mittel">Mittel</option>
        <option value="schwer">Schwer</option>
    </select><br><br>

    <h3>Antwortmöglichkeiten</h3>

    <?php for ($i = 0; $i < 4; $i++): ?>
    <label>
        <input type="checkbox" name="correct_answers[]" value="<?php echo $i; ?>">
        Richtige Antwort
    </label><br>
    <input type="text" name="answers[]" size="60" required><br><br>
<?php endfor; ?>

    <button type="submit">Frage speichern</button>
</form>

<?php require_once '../includes/footer.php'; ?>