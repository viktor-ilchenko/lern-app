<?php
require_once '../includes/auth.php';
require_once '../config/db.php';

if (!isset($_SESSION['test'])) {
    header('Location: start.php');
    exit;
}

$test = $_SESSION['test'];
$currentIndex = $test['current_index'];
$questionIds = $test['question_ids'];

if ($currentIndex >= count($questionIds)) {
    header('Location: finish.php');
    exit;
}

$questionId = $questionIds[$currentIndex];

$stmt = $pdo->prepare('SELECT * FROM questions WHERE id = ?');
$stmt->execute([$questionId]);
$question = $stmt->fetch(PDO::FETCH_ASSOC);

$stmt = $pdo->prepare('SELECT * FROM answers WHERE question_id = ? ORDER BY id ASC');
$stmt->execute([$questionId]);
$answers = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php require_once '../includes/header.php'; ?>

<h1>
    Frage <?php echo $currentIndex + 1; ?>
    von
    <?php echo count($questionIds); ?>
</h1>

<p>
    <?php echo htmlspecialchars($question['question_text']); ?>
</p>

<form id="answerForm">

    <input
        type="hidden"
        name="question_id"
        value="<?php echo $questionId; ?>"
    >

    <?php foreach ($answers as $answer): ?>

        <label>
            <input
                type="checkbox"
                name="answers[]"
                value="<?php echo $answer['id']; ?>"
            >

            <?php echo htmlspecialchars($answer['answer_text']); ?>
        </label>

        <br>

    <?php endforeach; ?>

    <br>

    <button type="submit" id="checkButton">
        Antwort prüfen
    </button>

</form>

<div id="resultBox" style="margin-top: 20px;"></div>

<script>
document.getElementById('answerForm').addEventListener('submit', function(event) {
    event.preventDefault();

    const form = document.getElementById('answerForm');
    const formData = new FormData(form);

    fetch('check-answer.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        const resultBox = document.getElementById('resultBox');

        if (!data.success) {
            resultBox.innerHTML = '<p style="color:red;">' + data.message + '</p>';
            return;
        }

        let html = '';

        if (data.is_correct) {
    html += '<p style="color:#22c55e;font-size:20px;font-weight:bold;">✅ Richtig!</p>';
} else {
    html += '<p style="color:#ef4444;font-size:20px;font-weight:bold;">❌ Falsch!</p>';
    html += '<p><strong>Richtige Antwort:</strong> ';
    html += '<span style="color:#22c55e;font-weight:bold;">';

    data.correct_answers.forEach(function(answer, index) {
        if (index > 0) {
            html += ', ';
        }

        html += answer;
    });

    html += '</span></p>';
}

        if (data.is_finished) {
    html += '<p><a class="btn btn-primary" href="finish.php">Zum Ergebnis</a></p>';
} else {
    html += '<p><a class="btn btn-primary" href="question.php">Nächste Frage →</a></p>';
}

        resultBox.innerHTML = html;

        document.getElementById('checkButton').disabled = true;

        const inputs = form.querySelectorAll('input[type="checkbox"]');
        inputs.forEach(function(input) {
            input.disabled = true;
        });
    });
});
</script>

<?php require_once '../includes/footer.php'; ?>