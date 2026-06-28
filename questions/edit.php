<?php
require_once '../includes/auth.php';
require_once '../config/db.php';

if ($_SESSION['role'] !== 'admin') {
    die('Kein Zugriff. Diese Seite ist nur für Administratoren.');
}

$id = $_GET['id'] ?? null;

if (!$id) {
    header('Location: list.php');
    exit;
}

$error = '';
$success = '';

$stmt = $pdo->prepare('SELECT * FROM questions WHERE id = ?');
$stmt->execute([$id]);
$question = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$question) {
    die('Frage nicht gefunden.');
}

$stmt = $pdo->prepare('SELECT * FROM answers WHERE question_id = ? ORDER BY id ASC');
$stmt->execute([$id]);
$answers = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $questionText = trim($_POST['question_text'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $difficulty = $_POST['difficulty'] ?? 'medium';
    $answerTexts = $_POST['answers'] ?? [];
    $answerIds = $_POST['answer_ids'] ?? [];
    $correctAnswers = $_POST['correct_answers'] ?? [];

    if ($questionText === '' || $category === '') {
        $error = 'Bitte Frage und Kategorie ausfüllen.';
    } elseif (count(array_filter($answerTexts)) < 2) {
        $error = 'Bitte mindestens zwei Antwortmöglichkeiten eingeben.';
    } elseif (empty($correctAnswers)) {
        $error = 'Bitte mindestens eine richtige Antwort auswählen.';
    } else {
        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare(
                'UPDATE questions SET question_text = ?, category = ?, difficulty = ? WHERE id = ?'
            );
            $stmt->execute([$questionText, $category, $difficulty, $id]);

            $stmtAnswer = $pdo->prepare(
                'UPDATE answers SET answer_text = ?, is_correct = ? WHERE id = ? AND question_id = ?'
            );

            foreach ($answerTexts as $index => $answerText) {
                $answerText = trim($answerText);
                $answerId = $answerIds[$index];

                $isCorrect = in_array((string)$index, $correctAnswers) ? 1 : 0;

                $stmtAnswer->execute([$answerText, $isCorrect, $answerId, $id]);
            }

            $pdo->commit();

            $success = 'Frage wurde erfolgreich aktualisiert.';

            $stmt = $pdo->prepare('SELECT * FROM questions WHERE id = ?');
            $stmt->execute([$id]);
            $question = $stmt->fetch(PDO::FETCH_ASSOC);

            $stmt = $pdo->prepare('SELECT * FROM answers WHERE question_id = ? ORDER BY id ASC');
            $stmt->execute([$id]);
            $answers = $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            $pdo->rollBack();
            $error = 'Fehler beim Aktualisieren der Frage.';
        }
    }
}
?>

<?php require_once '../includes/header.php'; ?>

<h1>Frage bearbeiten</h1>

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
    <textarea name="question_text" rows="4" cols="60" required><?php echo htmlspecialchars($question['question_text']); ?></textarea><br><br>

    <label>Kategorie:</label><br>
    <input type="text" name="category" value="<?php echo htmlspecialchars($question['category']); ?>" required><br><br>

    <label>Schwierigkeit:</label><br>
    <select name="difficulty" required>
    <option value="einfach" <?php if ($question['difficulty'] === 'einfach') echo 'selected'; ?>>Einfach</option>
    <option value="mittel" <?php if ($question['difficulty'] === 'mittel') echo 'selected'; ?>>Mittel</option>
    <option value="schwer" <?php if ($question['difficulty'] === 'schwer') echo 'selected'; ?>>Schwer</option>
</select><br><br>

    <h3>Antwortmöglichkeiten</h3>

    <?php foreach ($answers as $index => $answer): ?>
        <input type="hidden" name="answer_ids[]" value="<?php echo htmlspecialchars($answer['id']); ?>">

        <label>
            <input type="checkbox"
                   name="correct_answers[]"
                   value="<?php echo $index; ?>"
                   <?php if ($answer['is_correct']) echo 'checked'; ?>>
            Richtige Antwort
        </label><br>

        <input type="text"
               name="answers[]"
               size="60"
               value="<?php echo htmlspecialchars($answer['answer_text']); ?>"
               required><br><br>
    <?php endforeach; ?>

    <button type="submit">Änderungen speichern</button>
</form>

<?php require_once '../includes/footer.php'; ?>