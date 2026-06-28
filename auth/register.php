<?php
session_start();
require_once '../config/db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $email === '' || $password === '') {
        $error = 'Bitte alle Felder ausfüllen.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Bitte eine gültige E-Mail-Adresse eingeben.';
    } elseif (strlen($password) < 6) {
        $error = 'Das Passwort muss mindestens 6 Zeichen lang sein.';
    } else {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        try {
            $stmt = $pdo->prepare(
                'INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)'
            );
            $stmt->execute([$username, $email, $passwordHash]);

            $success = 'Registrierung erfolgreich. Du kannst dich jetzt anmelden.';
        } catch (PDOException $e) {
            $error = 'Benutzername oder E-Mail ist bereits vergeben.';
        }
    }
}
?>

<?php require_once '../includes/header.php'; ?>

<div class="auth-box">

<h1>Registrierung</h1>

<?php if ($error): ?>
    <p style="color: red;"><?php echo htmlspecialchars($error); ?></p>
<?php endif; ?>

<?php if ($success): ?>
    <p style="color: green;"><?php echo htmlspecialchars($success); ?></p>
<?php endif; ?>

<form method="post">
    <label>Benutzername:</label><br>
    <input type="text" name="username" required><br><br>

    <label>E-Mail:</label><br>
    <input type="email" name="email" required><br><br>

    <label>Passwort:</label><br>
    <input type="password" name="password" required><br><br>

    <button type="submit">Registrieren</button>
</form>

<p>
    <a href="login.php">Zur Anmeldung</a>
</p>

</div>

<?php require_once '../includes/footer.php'; ?>