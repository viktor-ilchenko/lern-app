<?php
session_start();
require_once '../config/db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = 'Bitte E-Mail und Passwort eingeben.';
    } else {
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            header('Location: ../dashboard/index.php');
            exit;
        } else {
            $error = 'E-Mail oder Passwort ist falsch.';
        }
    }
}
?>

<?php require_once '../includes/header.php'; ?>

<div class="auth-box">

<h1>Anmeldung</h1>

<?php if ($error): ?>
    <p style="color: red;"><?php echo htmlspecialchars($error); ?></p>
<?php endif; ?>

<form method="post">
    <label>E-Mail:</label><br>
    <input type="email" name="email" required><br><br>

    <label>Passwort:</label><br>
    <input type="password" name="password" required><br><br>

    <button type="submit">Anmelden</button>
</form>

<p>
    Noch kein Konto?
    <a href="register.php">Jetzt registrieren</a>
</p>

</div>

<?php require_once '../includes/footer.php'; ?>