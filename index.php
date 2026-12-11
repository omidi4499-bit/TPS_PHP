<?php
session_start();

$fichierChat = __DIR__ . '/messages.txt';
$nombreMessages = 15;
$erreur = '';

function lireMessages($fichier, $limite)
{
    if (!is_file($fichier)) {
        return [];
    }

    if (!is_readable($fichier)) {
        return false;
    }

    $lignes = file($fichier, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lignes === false) {
        return false;
    }

    $messages = [];
    foreach (array_slice($lignes, -$limite) as $ligne) {
        $elements = explode('|', $ligne, 3);
        if (count($elements) === 3) {
            $messages[] = [
                'date' => $elements[0],
                'pseudo' => $elements[1],
                'texte' => $elements[2],
            ];
        }
    }

    return $messages;
}

if (isset($_GET['messages'])) {
    $messagesJson = lireMessages($fichierChat, $nombreMessages);
    header('Content-Type: application/json; charset=utf-8');
    if ($messagesJson === false) {
        http_response_code(500);
        echo json_encode(['erreur' => 'Impossible de lire le fichier messages.txt.']);
    } else {
        echo json_encode($messagesJson);
    }
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'choisir_pseudo' || $action === 'changer_pseudo') {
        $pseudo = trim($_POST['pseudo'] ?? '');
        $pseudo = preg_replace('/[|\r\n\x00-\x1F]/', '', $pseudo);

        if ($pseudo === '' || strlen($pseudo) > 60) {
            $erreur = 'Choisissez un pseudo de 1 à 60 caractères.';
        } else {
            $_SESSION['pseudo'] = $pseudo;
            header('Location: index.php');
            exit;
        }
    } elseif ($action === 'envoyer' && !empty($_SESSION['pseudo'])) {
        $texte = trim($_POST['message'] ?? '');
        $texte = preg_replace('/[\r\n\x00-\x08\x0B\x0C\x0E-\x1F]/', ' ', $texte);

        if ($texte === '') {
            $erreur = 'Écrivez un message avant de l’envoyer.';
        } elseif (strlen($texte) > 1000) {
            $erreur = 'Votre message ne peut pas dépasser 1 000 caractères.';
        } else {
            $date = date('d/m/Y H:i:s');
            $ligne = $date . '|' . $_SESSION['pseudo'] . '|' . $texte . PHP_EOL;
            $resultat = file_put_contents($fichierChat, $ligne, FILE_APPEND | LOCK_EX);

            if ($resultat === false || $resultat !== strlen($ligne)) {
                $erreur = 'Le message n’a pas pu être enregistré. Vérifiez les droits sur le fichier messages.txt.';
            } else {
                header('Location: index.php');
                exit;
            }
        }
    }
}

$pseudoActuel = $_SESSION['pseudo'] ?? '';
$messages = lireMessages($fichierChat, $nombreMessages);
if ($messages === false) {
    $messages = [];
    $erreur = 'Impossible de lire le fichier messages.txt. Vérifiez ses droits d’accès.';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#10172a">
    <title>Salon de discussion — TP 03</title>
    <style>
        :root {
            color-scheme: light;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif;
            color: #172033;
            background: #f3f5fa;
        }
        * { box-sizing: border-box; }
        body {
            min-height: 100vh;
            margin: 0;
            display: grid;
            place-items: center;
            padding: 24px 16px;
            background: radial-gradient(ellipse at top, #e6edff 0, #f3f5fa 52%);
        }
        .app {
            width: min(100%, 760px);
            overflow: hidden;
            border: 1px solid #e1e6f0;
            border-radius: 20px;
            background: #fff;
            box-shadow: 0 24px 70px rgba(34, 48, 82, .12);
        }
        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 22px 26px;
            color: white;
            background: #17233c;
        }
        .brand { display: flex; align-items: center; gap: 13px; }
        .brand-icon {
            display: grid;
            width: 44px;
            height: 44px;
            place-items: center;
            border-radius: 14px;
            background: #33486f;
            font-size: 22px;
        }
        h1 { margin: 0; font-size: 19px; letter-spacing: -.02em; }
        .subtitle { margin: 4px 0 0; color: #bdc9df; font-size: 13px; }
        .online { color: #d8f6e5; font-size: 12px; white-space: nowrap; }
        .online::before {
            display: inline-block;
            width: 8px;
            height: 8px;
            margin-right: 7px;
            border-radius: 50%;
            background: #51d493;
            content: "";
        }
        .toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            padding: 15px 26px;
            border-bottom: 1px solid #edf0f5;
        }
        .identity { color: #59647a; font-size: 13px; }
        .identity strong { color: #202b42; }
        .change-pseudo { display: flex; gap: 8px; }
        .toolbar-actions { display: flex; align-items: center; flex-wrap: wrap; gap: 10px; }
        .refresh-status { color: #8c3434; font-size: 11px; }
        input {
            min-width: 0;
            border: 1px solid #dce2ed;
            border-radius: 10px;
            outline: none;
            padding: 11px 13px;
            color: #172033;
            font: inherit;
        }
        input:focus { border-color: #667eea; box-shadow: 0 0 0 3px #667eea22; }
        .change-pseudo input { width: 150px; padding: 8px 10px; font-size: 12px; }
        button {
            border: 0;
            border-radius: 10px;
            padding: 10px 14px;
            color: white;
            background: #5269dc;
            font: inherit;
            font-weight: 650;
            cursor: pointer;
            transition: background .15s, transform .15s;
        }
        button:hover { background: #4056c5; }
        button:active { transform: translateY(1px); }
        button:focus-visible, a:focus-visible { outline: 3px solid #91a1ff; outline-offset: 2px; }
        .quiet-button { padding: 8px 11px; color: #43516c; background: #f0f3f9; font-size: 12px; }
        .quiet-button:hover { background: #e5eaf4; }
        .chat {
            height: min(54vh, 430px);
            min-height: 260px;
            overflow-y: auto;
            padding: 22px 26px;
            background: #fbfcfe;
            scroll-behavior: smooth;
        }
        .message {
            max-width: 86%;
            margin: 0 0 15px;
            padding: 11px 14px;
            border: 1px solid #e8ecf3;
            border-radius: 4px 15px 15px 15px;
            background: white;
            overflow-wrap: anywhere;
        }
        .message-head { display: flex; flex-wrap: wrap; align-items: baseline; gap: 8px; margin-bottom: 5px; }
        .message-head strong { color: #344a9b; font-size: 13px; }
        .message time { color: #929bad; font-size: 11px; }
        .message-text { margin: 0; color: #303b50; font-size: 14px; line-height: 1.5; white-space: pre-wrap; }
        .empty {
            display: grid;
            height: 100%;
            min-height: 210px;
            place-content: center;
            text-align: center;
            color: #7d8799;
        }
        .empty-icon { margin-bottom: 10px; font-size: 30px; }
        .empty p { margin: 0; font-size: 14px; }
        .composer { padding: 17px 26px 21px; border-top: 1px solid #edf0f5; }
        .compose-row { display: flex; gap: 10px; }
        .compose-row input { flex: 1; }
        .hint { margin: 9px 2px 0; color: #929bad; font-size: 11px; }
        .alert { margin: 16px 26px 0; padding: 11px 13px; border-radius: 9px; color: #8c3434; background: #fff0ef; font-size: 13px; }
        .welcome { width: min(100%, 430px); padding: 34px; }
        .sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            clip-path: inset(50%);
        }
        .welcome p { color: #68748a; line-height: 1.6; }
        .welcome form { display: flex; gap: 10px; margin-top: 22px; }
        .welcome input { flex: 1; }
        @media (max-width: 540px) {
            body { padding: 10px; }
            .app { border-radius: 15px; }
            .topbar { padding: 18px; }
            .toolbar { align-items: flex-start; flex-direction: column; padding: 14px 18px; }
            .change-pseudo { width: 100%; }
            .change-pseudo input { flex: 1; }
            .chat { padding: 18px; }
            .composer { padding: 15px 18px 18px; }
            .compose-row button { padding: 10px 12px; }
            .message { max-width: 96%; }
            .welcome { padding: 26px 20px; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { scroll-behavior: auto !important; transition-duration: .01ms !important; }
        }
    </style>
</head>
<body>
<?php if ($pseudoActuel === ''): ?>
    <main class="app welcome">
        <div class="brand-icon" aria-hidden="true">💬</div>
        <h1>Bienvenue dans le salon</h1>
        <p>Choisissez un pseudo pour rejoindre la discussion. Vous pourrez le modifier à tout moment.</p>
        <?php if ($erreur !== ''): ?><div class="alert" role="alert"><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
        <form method="post" action="index.php">
            <input type="hidden" name="action" value="choisir_pseudo">
            <label class="sr-only" for="pseudo">Votre pseudo</label>
            <input id="pseudo" type="text" name="pseudo" maxlength="60" placeholder="Ex. Camille" autocomplete="nickname" required autofocus>
            <button type="submit">Rejoindre</button>
        </form>
    </main>
<?php else: ?>
    <main class="app">
        <header class="topbar">
            <div class="brand">
                <div class="brand-icon" aria-hidden="true">💬</div>
                <div>
                    <h1>Salon de discussion</h1>
                    <p class="subtitle">Échangez en direct avec les autres participants</p>
                </div>
            </div>
            <span class="online">Salon ouvert</span>
        </header>

        <div class="toolbar">
            <div class="identity">Connecté en tant que <strong><?= htmlspecialchars($pseudoActuel, ENT_QUOTES, 'UTF-8') ?></strong></div>
            <div class="toolbar-actions">
                <button class="quiet-button" id="refresh" type="button">Actualiser</button>
                <span class="refresh-status" id="refresh-status" role="status" aria-live="polite"></span>
                <form class="change-pseudo" method="post" action="index.php">
                    <input type="hidden" name="action" value="changer_pseudo">
                    <label class="sr-only" for="nouveau-pseudo">Changer de pseudo</label>
                    <input id="nouveau-pseudo" type="text" name="pseudo" maxlength="60" placeholder="Nouveau pseudo" value="<?= htmlspecialchars($pseudoActuel, ENT_QUOTES, 'UTF-8') ?>" required>
                    <button class="quiet-button" type="submit">Modifier</button>
                </form>
            </div>
        </div>

        <?php if ($erreur !== ''): ?><div class="alert" role="alert"><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>

        <section id="chat" class="chat" aria-label="Historique des messages" aria-live="polite" aria-relevant="additions text">
            <?php if ($messages === []): ?>
                <div class="empty"><div class="empty-icon" aria-hidden="true">✉️</div><p>Aucun message pour le moment.<br>À vous de lancer la discussion !</p></div>
            <?php else: ?>
                <?php foreach ($messages as $message): ?>
                    <article class="message">
                        <div class="message-head">
                            <strong><?= htmlspecialchars($message['pseudo'], ENT_QUOTES, 'UTF-8') ?></strong>
                            <time><?= htmlspecialchars($message['date'], ENT_QUOTES, 'UTF-8') ?></time>
                        </div>
                        <p class="message-text"><?= htmlspecialchars($message['texte'], ENT_QUOTES, 'UTF-8') ?></p>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>

        <form class="composer" method="post" action="index.php">
            <input type="hidden" name="action" value="envoyer">
            <label class="sr-only" for="message">Votre message</label>
            <div class="compose-row">
                <input id="message" type="text" name="message" maxlength="1000" placeholder="Écrivez votre message..." autocomplete="off" required>
                <button type="submit">Envoyer</button>
            </div>
            <p class="hint">Les 15 derniers messages sont conservés dans le fil. Actualisation automatique toutes les 5 secondes.</p>
        </form>
    </main>
    <script>
        (function () {
            var chat = document.getElementById('chat');
            var status = document.getElementById('refresh-status');
            var refreshButton = document.getElementById('refresh');
            var url = 'index.php?messages=1';

            function afficherMessages(messages) {
                var procheDuBas = chat.scrollHeight - chat.scrollTop - chat.clientHeight < 60;
                chat.replaceChildren();

                if (messages.length === 0) {
                    var empty = document.createElement('div');
                    empty.className = 'empty';
                    empty.textContent = 'Aucun message pour le moment. À vous de lancer la discussion !';
                    chat.appendChild(empty);
                    return;
                }

                messages.forEach(function (message) {
                    var article = document.createElement('article');
                    var head = document.createElement('div');
                    var author = document.createElement('strong');
                    var time = document.createElement('time');
                    var content = document.createElement('p');

                    article.className = 'message';
                    head.className = 'message-head';
                    author.textContent = message.pseudo;
                    time.textContent = message.date;
                    content.className = 'message-text';
                    content.textContent = message.texte;
                    head.append(author, time);
                    article.append(head, content);
                    chat.appendChild(article);
                });

                if (procheDuBas) {
                    chat.scrollTop = chat.scrollHeight;
                }
            }

            function actualiser() {
                fetch(url, { cache: 'no-store' })
                    .then(function (response) {
                        if (!response.ok) {
                            throw new Error('Échec de la mise à jour du fil.');
                        }
                        return response.json();
                    })
                    .then(function (messages) {
                        if (!Array.isArray(messages)) {
                            throw new Error(messages.erreur || 'Réponse de mise à jour invalide.');
                        }
                        afficherMessages(messages);
                        status.textContent = '';
                    })
                    .catch(function (error) {
                        console.error(error);
                        status.textContent = 'Actualisation impossible.';
                    });
            }

            chat.scrollTop = chat.scrollHeight;
            refreshButton.addEventListener('click', actualiser);
            window.setInterval(actualiser, 5000);
        }());
    </script>
<?php endif; ?>
</body>
</html>
