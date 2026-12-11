<?php
session_start();

function genererCaptcha(): void
{
    if (random_int(0, 1) === 0) {
        $a = random_int(2, 15);
        $b = random_int(2, 15);
        $_SESSION['captcha_question'] = "Combien font $a + $b ?";
        $_SESSION['captcha_reponse'] = (string) ($a + $b);
        return;
    }

    $caracteres = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    $code = '';
    for ($i = 0; $i < 5; $i++) {
        $code .= $caracteres[random_int(0, strlen($caracteres) - 1)];
    }

    $_SESSION['captcha_question'] = 'Recopiez le code affiché (majuscules seulement).';
    $_SESSION['captcha_reponse'] = $code;
}

$feedback = '';
$feedbackType = '';

if (isset($_GET['refresh']) || !isset($_SESSION['captcha_reponse'])) {
    genererCaptcha();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $saisie = isset($_POST['captcha_input']) && is_string($_POST['captcha_input'])
        ? trim($_POST['captcha_input'])
        : '';
    $nom = isset($_POST['nom']) && is_string($_POST['nom'])
        ? trim($_POST['nom'])
        : '';

    if ($nom === '') {
        $feedback = 'Veuillez saisir votre nom.';
        $feedbackType = 'error';
        genererCaptcha();
    } elseif (isset($_SESSION['captcha_reponse']) && hash_equals($_SESSION['captcha_reponse'], $saisie)) {
        $feedback = 'Vérification réussie. Merci, ' . $nom . ' !';
        $feedbackType = 'success';
        genererCaptcha();
    } else {
        $feedback = 'Réponse incorrecte. Un nouveau défi vous a été proposé.';
        $feedbackType = 'error';
        genererCaptcha();
    }
}

$action = htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f4f7fb">
    <title>Vérification CAPTCHA</title>
    <style>
        :root {
            color-scheme: light;
            font-family: Inter, "Segoe UI", Arial, sans-serif;
            color: #17243b;
            background: #f4f7fb;
        }

        * { box-sizing: border-box; }

        body {
            min-height: 100vh;
            margin: 0;
            display: grid;
            place-items: center;
            padding: 24px;
            background:
                radial-gradient(ellipse at 12% 10%, #e1eaff 0, transparent 36%),
                radial-gradient(ellipse at 90% 90%, #dff7f2 0, transparent 32%),
                #f4f7fb;
        }

        .card {
            width: min(100%, 460px);
            padding: 38px;
            background: #fff;
            border: 1px solid #e6ebf2;
            border-radius: 22px;
            box-shadow: 0 24px 70px rgb(29 51 84 / 12%);
        }

        .icon {
            width: 52px;
            height: 52px;
            display: grid;
            place-items: center;
            margin-bottom: 22px;
            border-radius: 16px;
            background: #edf3ff;
            color: #315ed0;
            font-size: 25px;
        }

        h1 { margin: 0 0 10px; font-size: 25px; letter-spacing: -0.5px; }
        .intro { margin: 0 0 26px; color: #65728a; line-height: 1.55; }
        .field-label { display: block; margin: 0 0 8px; font-size: 14px; font-weight: 650; }

        input {
            width: 100%;
            min-height: 48px;
            padding: 0 14px;
            border: 1px solid #d9e0eb;
            border-radius: 10px;
            outline: none;
            color: inherit;
            font: inherit;
            transition: border-color .15s, box-shadow .15s;
        }

        input:focus {
            border-color: #5278e5;
            box-shadow: 0 0 0 3px rgb(82 120 229 / 15%);
        }

        .challenge-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin: 22px 0 10px;
        }

        .challenge-heading .field-label { margin: 0; }
        .refresh { color: #315ed0; font-size: 13px; font-weight: 650; text-decoration: none; }
        .refresh:hover { text-decoration: underline; }

        .challenge {
            min-height: 68px;
            display: grid;
            place-items: center;
            margin-bottom: 14px;
            padding: 12px;
            border: 1px dashed #b9c9ed;
            border-radius: 12px;
            background: #f6f8ff;
            color: #344c7c;
            text-align: center;
            font-size: 17px;
        }

        .challenge-code {
            color: #244eaf;
            font-family: "Courier New", monospace;
            font-size: 24px;
            font-weight: 700;
            letter-spacing: 8px;
        }

        .submit {
            width: 100%;
            min-height: 50px;
            margin-top: 22px;
            border: 0;
            border-radius: 10px;
            background: #315ed0;
            color: #fff;
            cursor: pointer;
            font: inherit;
            font-weight: 700;
            transition: background .15s, transform .15s;
        }

        .submit:hover { background: #244eaf; }
        .submit:active { transform: translateY(1px); }

        .feedback {
            margin: 0 0 20px;
            padding: 12px 14px;
            border-radius: 10px;
            line-height: 1.45;
        }

        .feedback.success { background: #eaf8f0; color: #17643b; }
        .feedback.error { background: #fff0ef; color: #a52e28; }
        .note { margin: 18px 0 0; color: #7a879b; font-size: 12px; text-align: center; }

        @media (max-width: 480px) {
            .card { padding: 28px 22px; }
            h1 { font-size: 22px; }
        }
    </style>
</head>
<body>
    <main class="card">
        <div class="icon" aria-hidden="true">✓</div>
        <h1>Vérification de sécurité</h1>
        <p class="intro">Confirmez que vous êtes une personne avant de valider le formulaire.</p>

        <?php if ($feedback !== ''): ?>
            <p class="feedback <?= $feedbackType ?>" role="status">
                <?= htmlspecialchars($feedback, ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>

        <form method="post" action="<?= $action ?>">
            <label class="field-label" for="nom">Votre nom</label>
            <input id="nom" type="text" name="nom" maxlength="100" autocomplete="name" required>

            <div class="challenge-heading">
                <span class="field-label">Défi de vérification</span>
                <a class="refresh" href="?refresh=1" aria-label="Générer un nouveau défi">↻ Nouveau défi</a>
            </div>
            <div class="challenge" aria-live="polite">
                <?php if (isset($_SESSION['captcha_reponse']) && strlen($_SESSION['captcha_reponse']) === 5): ?>
                    <span class="challenge-code"><?= htmlspecialchars($_SESSION['captcha_reponse'], ENT_QUOTES, 'UTF-8') ?></span>
                <?php else: ?>
                    <?= htmlspecialchars($_SESSION['captcha_question'], ENT_QUOTES, 'UTF-8') ?>
                <?php endif; ?>
            </div>
            <label class="field-label" for="captcha_input">Votre réponse</label>
            <input id="captcha_input" type="text" name="captcha_input" autocomplete="off" required>
            <button class="submit" type="submit">Vérifier et envoyer</button>
        </form>

        <p class="note">La réponse doit correspondre exactement au défi affiché.</p>
    </main>
</body>
</html>
