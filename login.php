<?php
session_start();

// Si déjà connecté, redirection vers l'espace membre
if (isset($_SESSION['user'])) {
    header('Location: profil.php');
    exit;
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Utilisateurs simulés (en production, récupérer depuis MySQL via PDO)
$utilisateursValides = [
    'admin' => [
        'login' => 'admin',
        'nom' => 'othman',
        'role' => 'Ingénieur GI',
        'password_hash' => password_hash('Ensa@2026', PASSWORD_DEFAULT)
    ],
    'member' => [
        'login' => 'member',
        'nom' => 'membre',
        'role' => 'Ingénieur GIIA',
        'password_hash' => password_hash('Ensas@2026', PASSWORD_DEFAULT)
    ]
];

$erreur = '';
$loginSaisi = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'], $token)) {
        $erreur = "Votre session a expiré. Veuillez réessayer.";
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    $login = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';
    $loginSaisi = $login;

    $utilisateurValide = $utilisateursValides[$login] ?? null;

    if (!$erreur && $utilisateurValide !== null &&
        hash_equals($utilisateurValide['login'], $login) &&
        password_verify($password, $utilisateurValide['password_hash'])) {
        session_regenerate_id(true); // Sécurité contre la fixation de session
        $_SESSION['user'] = [
            'login' => $utilisateurValide['login'],
            'nom'   => $utilisateurValide['nom'],
            'role'  => $utilisateurValide['role']
        ];
        unset($_SESSION['csrf_token']);
        header('Location: profil.php');
        exit;
    } elseif (!$erreur) {
        $erreur = "Identifiant ou mot de passe incorrect.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TP 05 - Connexion</title>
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

        .login-card {
            width: min(420px, calc(100% - 32px));
            padding: 32px;
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 16px 40px rgba(30, 64, 175, 0.15);
        }

        h1 {
            margin: 0 0 24px;
            font-size: 1.55rem;
            text-align: center;
        }

        .field {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 700;
        }

        input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #b7c1d1;
            border-radius: 8px;
            font: inherit;
        }

        input:focus {
            outline: 3px solid rgba(37, 99, 235, 0.18);
            border-color: #2563eb;
        }

        button {
            width: 100%;
            padding: 12px;
            border: 0;
            border-radius: 8px;
            background: #2563eb;
            color: #fff;
            font: inherit;
            font-weight: 700;
            cursor: pointer;
        }

        button:hover {
            background: #1d4ed8;
        }

        .error {
            margin: 0 0 18px;
            padding: 12px;
            border-radius: 8px;
            background: #fee2e2;
            color: #991b1b;
        }
    </style>
</head>
<body>
    <main class="login-card">
        <h1>Connexion à l'espace membre</h1>
        <?php if ($erreur): ?>
            <p class="error" role="alert"><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>
        <form method="post" action="login.php">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

            <div class="field">
                <label for="login">Identifiant</label>
                <input type="text" id="login" name="login" value="<?= htmlspecialchars($loginSaisi, ENT_QUOTES, 'UTF-8') ?>" autocomplete="username" required autofocus>
            </div>

            <div class="field">
                <label for="password">Mot de passe</label>
                <input type="password" id="password" name="password" autocomplete="current-password" required>
            </div>

            <button type="submit">Se connecter</button>
        </form>
    </main>
</body>
</html>