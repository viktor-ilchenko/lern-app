<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/lern-app/assets/css/style.css">
</head>
<body>

<header class="topbar">
    <div class="topbar-title">
        <div class="logo-main">
    <a class="logo-link" href="<?php echo isset($_SESSION['user_id']) ? '/lern-app/dashboard/index.php' : '/lern-app/auth/login.php'; ?>">
        Lern-App
    </a>
</div>
        <div class="logo-subtitle">
            IT-Abschlussprüfung Trainer
        </div>
    </div>

    <?php if (isset($_SESSION['user_id'])): ?>
    <div class="topbar-user">
        <span>
            <?php echo htmlspecialchars($_SESSION['username']); ?>
            <span class="muted">
                (<?php echo htmlspecialchars($_SESSION['role']); ?>)
            </span>
        </span>

        <a class="btn btn-danger btn-small"
           href="/lern-app/auth/logout.php">
            Abmelden
        </a>
    </div>
    <?php endif; ?>
</header>

<div class="container">