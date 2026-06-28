<?php
require_once '../includes/auth.php';
require_once '../config/db.php';

$stmt = $pdo->query('SELECT * FROM questions ORDER BY created_at DESC');
$questions = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php require_once '../includes/header.php'; ?>

<h1>Fragenpool</h1>

<p>
    <a class="btn btn-secondary" href="../dashboard/index.php">← Zurück zum Dashboard</a>
</p>

<?php if ($_SESSION['role'] === 'admin'): ?>
    <p>
        <a class="btn btn-primary" href="create.php">+ Neue Frage hinzufügen</a>
    </p>
<?php endif; ?>

<?php if (empty($questions)): ?>
    <p>Noch keine Fragen vorhanden.</p>
<?php else: ?>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Frage</th>
        <th>Kategorie</th>
        <th>Schwierigkeit</th>
        <th>Erstellt am</th>

        <?php if ($_SESSION['role'] === 'admin'): ?>
            <th>Aktionen</th>
        <?php endif; ?>
    </tr>

    <?php foreach ($questions as $question): ?>
        <tr>
            <td><?php echo htmlspecialchars($question['id']); ?></td>
            <td><?php echo htmlspecialchars($question['question_text']); ?></td>
            <td><?php echo htmlspecialchars($question['category']); ?></td>
            <td><?php echo htmlspecialchars($question['difficulty']); ?></td>
            <td><?php echo htmlspecialchars($question['created_at']); ?></td>

            <?php if ($_SESSION['role'] === 'admin'): ?>
                <td>
                <a class="btn btn-secondary btn-small"
   href="edit.php?id=<?php echo $question['id']; ?>">
    Bearbeiten
</a>

<a class="btn btn-danger btn-small"
   href="#"
   onclick="openDeleteModal('delete.php?id=<?php echo $question['id']; ?>'); return false;">
    Löschen
</a>
                </td>
            <?php endif; ?>
        </tr>
    <?php endforeach; ?>

</table>

<?php endif; ?>

<div id="deleteModal" class="delete-modal" onclick="closeDeleteModal()">
    <div class="delete-modal-box" onclick="event.stopPropagation()">
        <h3>Frage löschen</h3>
        <p>Möchten Sie diese Frage wirklich löschen?</p>

        <div class="delete-modal-actions">
            <button type="button" class="btn btn-secondary" onclick="closeDeleteModal()">
                Abbrechen
            </button>

            <a id="deleteConfirmLink" class="btn btn-danger" href="#">
                Löschen
            </a>
        </div>
    </div>
</div>

<script>
function openDeleteModal(deleteUrl) {
    document.getElementById('deleteConfirmLink').href = deleteUrl;
    document.getElementById('deleteModal').style.display = 'flex';
}

function closeDeleteModal() {
    document.getElementById('deleteModal').style.display = 'none';
}
</script>

<?php require_once '../includes/footer.php'; ?>