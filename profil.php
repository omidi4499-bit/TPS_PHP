<?php
session_start();

// Redirection automatique des visiteurs non connectés
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$user = $_SESSION['user'];

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TP 05 - Espace Membre</title>
    <style>
        :root {
            color-scheme: light;
            font-family: Arial, sans-serif;
        }

        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, #eef4ff, #dbeafe);
            color: #172033;
        }

        .profile-card {
            width: min(520px, calc(100% - 32px));
            padding: 32px;
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 16px 40px rgba(30, 64, 175, 0.15);
        }

        h1 {
            margin: 0 0 8px;
            font-size: 1.65rem;
        }

        .subtitle {
            margin: 0 0 24px;
            color: #64748b;
        }

        .details {
            margin: 0 0 24px;
            border-radius: 12px;
            background: #f8fafc;
        }

        .details div {
            display: grid;
            grid-template-columns: 120px 1fr;
            gap: 12px;
            padding: 14px 16px;
        }

        .details div + div {
            border-top: 1px solid #e2e8f0;
        }

        dt {
            font-weight: 700;
        }

        dd {
            margin: 0;
            overflow-wrap: anywhere;
        }

        button {
            width: 100%;
            padding: 12px;
            border: 1px solid #dc2626;
            border-radius: 8px;
            background: #fff;
            color: #b91c1c;
            font: inherit;
            font-weight: 700;
            cursor: pointer;
        }

        button:hover {
            background: #fef2f2;
        }

        @media (max-width: 420px) {
            .profile-card {
                padding: 24px;
            }

            .details div {
                grid-template-columns: 1fr;
                gap: 4px;
            }
        }
    </style>
</head>
<body>
    <main class="profile-card">
        <h1>Bienvenue, <?= htmlspecialchars($user['nom'], ENT_QUOTES, 'UTF-8') ?> !</h1>
        <p class="subtitle">Vous êtes connecté à votre espace membre.</p>

        <dl class="details">
            <div>
                <dt>Identifiant</dt>
                <dd><?= htmlspecialchars($user['login'], ENT_QUOTES, 'UTF-8') ?></dd>
            </div>
            <div>
                <dt>Rôle</dt>
                <dd><?= htmlspecialchars($user['role'], ENT_QUOTES, 'UTF-8') ?></dd>
            </div>
        </dl>

        <form method="post" action="logout.php">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
            <button type="submit">Se déconnecter</button>
        </form>
    </main>
</body>
</html>