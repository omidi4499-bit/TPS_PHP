<?php
$erreurs = [];
$valeurs = ['nom' => '', 'email' => '', 'telephone' => ''];
$valide = false;

function nettoyer($data) {
    return htmlspecialchars(stripslashes(trim($data)), ENT_QUOTES, 'UTF-8');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nomBrut = trim($_POST['nom'] ?? '');
    $emailBrut = trim($_POST['email'] ?? '');
    $telBrut = trim($_POST['telephone'] ?? '');
    $valeurs['nom'] = nettoyer($nomBrut);
    $valeurs['email'] = nettoyer($emailBrut);
    $valeurs['telephone'] = nettoyer($telBrut);

    if (empty($nomBrut)) {
        $erreurs['nom'] = "Le nom est obligatoire.";
    } elseif (!preg_match("/^[a-zA-ZÀ-ÿ\s'-]{2,40}$/u", $nomBrut)) {
        $erreurs['nom'] = "Le nom ne doit contenir que des lettres (2 à 40 caractères).";
    }

    if (empty($emailBrut)) {
        $erreurs['email'] = "L'adresse e-mail est obligatoire.";
    } elseif (!filter_var($emailBrut, FILTER_VALIDATE_EMAIL)) {
        $erreurs['email'] = "Format d'adresse e-mail invalide.";
    }

    if (empty($telBrut)) {
        $erreurs['telephone'] = "Le téléphone est obligatoire.";
    } elseif (!preg_match('/^0\d{9}$/', $telBrut)) {
        $erreurs['telephone'] = "Numéro invalide (10 chiffres attendus, commençant par 0).";
    }

    $pass = $_POST['password'] ?? '';
    $regexPass = '/^\S*(?=\S{8,})(?=\S*[A-Z])(?=\S*[\d])(?=\S*[\W])\S*$/';
    if (empty($pass)) {
        $erreurs['password'] = "Le mot de passe est obligatoire.";
    } elseif (!preg_match($regexPass, $pass)) {
        $erreurs['password'] = "Minimum 8 caractères, 1 majuscule, 1 chiffre et 1 caractère spécial.";
    }

    if (empty($erreurs)) {
        $valide = true;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TP 04 - Validation Formulaire</title>
    <style>
        :root {
            color-scheme: light;
            font-family: Arial, sans-serif;
            background: #eef2ff;
            color: #1f2937;
        }
        * { box-sizing: border-box; }
        body {
            min-height: 100vh;
            margin: 0;
            display: grid;
            place-items: center;
            padding: 24px;
        }
        main {
            width: min(520px, 100%);
            background: white;
            border-radius: 14px;
            box-shadow: 0 12px 35px rgba(31, 41, 55, 0.12);
            padding: 32px;
        }
        h2, h3 { margin-top: 0; }
        .field { margin-bottom: 18px; }
        label {
            display: block;
            font-weight: 700;
            margin-bottom: 7px;
        }
        input {
            width: 100%;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 11px 12px;
            font-size: 16px;
        }
        input:focus {
            outline: 3px solid #c7d2fe;
            border-color: #4f46e5;
        }
        input[aria-invalid="true"] { border-color: #dc2626; }
        .err {
            min-height: 1.25em;
            color: #b91c1c;
            font-size: 0.9em;
            display: block;
            margin-top: 5px;
        }
        button {
            width: 100%;
            border: 0;
            border-radius: 8px;
            background: #4f46e5;
            color: white;
            font-weight: 700;
            padding: 12px;
            cursor: pointer;
        }
        button:hover { background: #4338ca; }
        .success {
            margin-top: 24px;
            border-left: 4px solid #16a34a;
            background: #f0fdf4;
            padding: 16px;
            border-radius: 8px;
        }
        ul { margin-bottom: 0; }
    </style>
</head>
<body>
    <main>
        <h2>Inscription</h2>
        <form method="post" action="">
            <div class="field">
                <label for="nom">Nom</label>
                <input id="nom" type="text" name="nom" value="<?= $valeurs['nom'] ?>"
                       minlength="2" maxlength="40" autocomplete="name" required
                       aria-invalid="<?= isset($erreurs['nom']) ? 'true' : 'false' ?>"
                       aria-describedby="nom-error">
                <span class="err" id="nom-error"><?= $erreurs['nom'] ?? '' ?></span>
            </div>

            <div class="field">
                <label for="email">Adresse e-mail</label>
                <input id="email" type="email" name="email" value="<?= $valeurs['email'] ?>"
                       autocomplete="email" required
                       aria-invalid="<?= isset($erreurs['email']) ? 'true' : 'false' ?>"
                       aria-describedby="email-error">
                <span class="err" id="email-error"><?= $erreurs['email'] ?? '' ?></span>
            </div>

            <div class="field">
                <label for="telephone">Téléphone</label>
                <input id="telephone" type="tel" name="telephone" value="<?= $valeurs['telephone'] ?>"
                       inputmode="numeric" pattern="0[0-9]{9}" autocomplete="tel" required
                       aria-invalid="<?= isset($erreurs['telephone']) ? 'true' : 'false' ?>"
                       aria-describedby="telephone-error">
                <span class="err" id="telephone-error"><?= $erreurs['telephone'] ?? '' ?></span>
            </div>

            <div class="field">
                <label for="password">Mot de passe</label>
                <input id="password" type="password" name="password"
                       minlength="8" autocomplete="new-password" required
                       aria-invalid="<?= isset($erreurs['password']) ? 'true' : 'false' ?>"
                       aria-describedby="password-error">
                <span class="err" id="password-error"><?= $erreurs['password'] ?? '' ?></span>
            </div>

            <button type="submit">S'inscrire</button>
        </form>

        <?php if ($valide): ?>
            <section class="success" role="status" aria-live="polite">
                <h3>Inscription valide</h3>
                <ul>
                    <li><strong>Nom :</strong> <?= $valeurs['nom'] ?></li>
                    <li><strong>Email :</strong> <?= $valeurs['email'] ?></li>
                    <li><strong>Téléphone :</strong> <?= $valeurs['telephone'] ?></li>
                </ul>
            </section>
        <?php endif; ?>
    </main>
</body>
</html>