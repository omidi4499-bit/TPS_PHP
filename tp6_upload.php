<?php
session_start();

$dossier = __DIR__ . DIRECTORY_SEPARATOR . 'uploads';
$urlDossier = 'uploads/';
$tailleMax = 2 * 1024 * 1024;
$typesAutorises = [
    'jpg' => 'image/jpeg',
    'jpeg' => 'image/jpeg',
    'png' => 'image/png',
    'pdf' => 'application/pdf',
];
$erreursUpload = [
    UPLOAD_ERR_INI_SIZE => 'Le fichier dépasse la limite définie par le serveur.',
    UPLOAD_ERR_FORM_SIZE => 'Le fichier dépasse la limite du formulaire.',
    UPLOAD_ERR_PARTIAL => 'Le fichier n’a été que partiellement téléversé.',
    UPLOAD_ERR_NO_FILE => 'Aucun fichier n’a été sélectionné.',
    UPLOAD_ERR_NO_TMP_DIR => 'Le dossier temporaire du serveur est manquant.',
    UPLOAD_ERR_CANT_WRITE => 'Le serveur n’a pas pu écrire le fichier.',
    UPLOAD_ERR_EXTENSION => 'Une extension PHP a interrompu le téléversement.',
];

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrfToken = $_SESSION['csrf_token'];
$message = '';
$messageType = 'info';

if (!is_dir($dossier) && !mkdir($dossier, 0755, true) && !is_dir($dossier)) {
    $message = 'Impossible de créer le dossier de téléversement.';
    $messageType = 'error';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $message === '') {
    $tokenRecu = $_POST['csrf_token'] ?? '';
    if (!is_string($tokenRecu) || !hash_equals($csrfToken, $tokenRecu)) {
        $message = 'La requête a expiré ou n’est pas valide. Rechargez la page.';
        $messageType = 'error';
    } elseif (isset($_POST['delete'])) {
        $nom = $_POST['delete'];
        if (!is_string($nom) || basename($nom) !== $nom || $nom === '') {
            $message = 'Nom de fichier invalide.';
            $messageType = 'error';
        } else {
            $chemin = $dossier . DIRECTORY_SEPARATOR . $nom;
            if (is_file($chemin) && !is_link($chemin) && unlink($chemin)) {
                $message = 'Fichier supprimé.';
                $messageType = 'success';
            } else {
                $message = 'Impossible de supprimer ce fichier.';
                $messageType = 'error';
            }
        }
    } elseif (isset($_FILES['fichier']) && is_array($_FILES['fichier'])) {
        $fichier = $_FILES['fichier'];
        $codeErreur = $fichier['error'] ?? UPLOAD_ERR_NO_FILE;
        if (!is_int($codeErreur) || $codeErreur !== UPLOAD_ERR_OK) {
            $message = $erreursUpload[$codeErreur] ?? 'Erreur de téléversement inconnue.';
            $messageType = 'error';
        } elseif (
            !isset($fichier['tmp_name'], $fichier['name'], $fichier['size'])
            || !is_string($fichier['tmp_name'])
            || !is_string($fichier['name'])
            || !is_int($fichier['size'])
            || !is_uploaded_file($fichier['tmp_name'])
        ) {
            $message = 'Le fichier reçu est invalide.';
            $messageType = 'error';
        } elseif ($fichier['size'] <= 0 || $fichier['size'] > $tailleMax) {
            $message = 'Le fichier doit peser entre 1 octet et 2 Mo.';
            $messageType = 'error';
        } else {
            $extension = strtolower(pathinfo($fichier['name'], PATHINFO_EXTENSION));
            if (class_exists('finfo')) {
                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $mimeReel = $finfo->file($fichier['tmp_name']);
            } elseif (in_array($extension, ['jpg', 'jpeg', 'png'], true)) {
                $imageInfo = @getimagesize($fichier['tmp_name']);
                $mimeReel = is_array($imageInfo) ? ($imageInfo['mime'] ?? false) : false;
            } else {
                $handle = @fopen($fichier['tmp_name'], 'rb');
                $signature = $handle === false ? false : fread($handle, 5);
                if ($handle !== false) {
                    fclose($handle);
                }
                $mimeReel = $signature === '%PDF-' ? 'application/pdf' : false;
            }

            if (!isset($typesAutorises[$extension]) || $mimeReel !== $typesAutorises[$extension]) {
                $message = 'Format refusé. Seuls les fichiers JPG, PNG et PDF sont acceptés.';
                $messageType = 'error';
            } else {
                $nomUnique = 'doc_' . bin2hex(random_bytes(16)) . '.' . $extension;
                $destination = $dossier . DIRECTORY_SEPARATOR . $nomUnique;
                $reservation = @fopen($destination, 'x');

                if ($reservation === false) {
                    $message = 'Impossible de créer un nom de fichier unique.';
                    $messageType = 'error';
                } else {
                    fclose($reservation);
                    if (move_uploaded_file($fichier['tmp_name'], $destination)) {
                        $message = 'Fichier téléversé avec succès.';
                        $messageType = 'success';
                    } else {
                        unlink($destination);
                        $message = 'Le serveur n’a pas pu enregistrer le fichier.';
                        $messageType = 'error';
                    }
                }
            }
        }
    } else {
        $message = 'Aucun fichier n’a été reçu.';
        $messageType = 'error';
    }
}

$fichiers = [];
if (is_dir($dossier) && is_readable($dossier)) {
    foreach (scandir($dossier) as $nom) {
        $extension = strtolower(pathinfo($nom, PATHINFO_EXTENSION));
        $chemin = $dossier . DIRECTORY_SEPARATOR . $nom;
        if ($nom !== '.' && $nom !== '..' && isset($typesAutorises[$extension]) && is_file($chemin) && !is_link($chemin)) {
            $fichiers[] = $nom;
        }
    }
    sort($fichiers, SORT_NATURAL | SORT_FLAG_CASE);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TP 06 — Téléversement</title>
    <style>
        :root { color-scheme: light; font-family: system-ui, sans-serif; color: #172033; background: #f3f6fb; }
        * { box-sizing: border-box; }
        body { margin: 0; padding: 40px 18px; }
        main { max-width: 860px; margin: auto; }
        h1 { margin: 0 0 8px; font-size: clamp(1.7rem, 4vw, 2.3rem); }
        .intro { margin: 0 0 24px; color: #5b6578; }
        .panel { padding: 24px; border: 1px solid #e0e6f0; border-radius: 16px; background: #fff; box-shadow: 0 8px 28px #1f35600d; }
        .upload-form { display: flex; flex-wrap: wrap; align-items: center; gap: 12px; }
        input[type=file] { flex: 1 1 260px; min-width: 0; padding: 10px; border: 1px solid #cbd4e2; border-radius: 8px; }
        button, .download { border: 0; border-radius: 8px; padding: 10px 15px; color: #fff; background: #3156c8; font: inherit; font-weight: 650; cursor: pointer; text-decoration: none; }
        button:hover, .download:hover { background: #2344a8; }
        .notice { margin: 0 0 18px; padding: 12px 14px; border-radius: 8px; background: #eef2f8; }
        .notice.success { color: #14532d; background: #e9f8ef; }
        .notice.error { color: #8d2020; background: #fff0ef; }
        h2 { margin: 0 0 16px; font-size: 1.2rem; }
        .gallery { display: grid; grid-template-columns: repeat(auto-fill, minmax(210px, 1fr)); gap: 14px; margin: 22px 0 0; padding: 0; list-style: none; }
        .file-card { overflow: hidden; border: 1px solid #e0e6f0; border-radius: 12px; background: #fff; }
        .preview { display: grid; height: 150px; place-items: center; background: #f5f7fb; }
        .preview img { width: 100%; height: 100%; object-fit: cover; }
        .file-info { padding: 12px; }
        .file-name { overflow-wrap: anywhere; margin: 0 0 12px; font-size: .9rem; }
        .file-actions { display: flex; align-items: center; justify-content: space-between; gap: 8px; }
        .download { padding: 8px 11px; font-size: .88rem; }
        .delete-form { margin: 0; }
        .delete-button { padding: 8px 10px; color: #a12626; background: #fff0ef; font-size: .88rem; }
        .delete-button:hover { background: #ffe1df; }
        .empty { margin: 0; color: #687386; }
    </style>
</head>
<body>
<main>
    <h1>Mes fichiers</h1>
    <p class="intro">Téléversez et gérez vos images et documents en toute simplicité.</p>
    <section class="panel" aria-labelledby="upload-title">
        <?php if ($message !== ''): ?>
            <p class="notice <?= htmlspecialchars($messageType, ENT_QUOTES, 'UTF-8') ?>" role="status">
                <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>
        <h2 id="upload-title">Ajouter un fichier</h2>
        <form class="upload-form" method="post" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
            <input type="file" name="fichier" accept=".jpg,.jpeg,.png,.pdf" required>
            <button type="submit">Téléverser</button>
        </form>
        <p class="intro">Formats acceptés : JPG, PNG ou PDF — taille maximale : 2 Mo.</p>
    </section>

    <section aria-labelledby="gallery-title">
        <h2 id="gallery-title" style="margin-top: 30px;">Fichiers enregistrés (<?= count($fichiers) ?>)</h2>
        <?php if ($fichiers === []): ?>
            <p class="empty">Aucun fichier pour le moment.</p>
        <?php else: ?>
            <ul class="gallery">
                <?php foreach ($fichiers as $nom): ?>
                    <?php
                    $extension = strtolower(pathinfo($nom, PATHINFO_EXTENSION));
                    $url = $urlDossier . rawurlencode($nom);
                    ?>
                    <li class="file-card">
                        <a class="preview" href="<?= htmlspecialchars($url, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" aria-label="Ouvrir <?= htmlspecialchars($nom, ENT_QUOTES, 'UTF-8') ?>">
                            <?php if (in_array($extension, ['jpg', 'jpeg', 'png'], true)): ?>
                                <img src="<?= htmlspecialchars($url, ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($nom, ENT_QUOTES, 'UTF-8') ?>" loading="lazy">
                            <?php else: ?>
                                <span aria-hidden="true" style="font-size: 3rem;">PDF</span>
                            <?php endif; ?>
                        </a>
                        <div class="file-info">
                            <p class="file-name"><?= htmlspecialchars($nom, ENT_QUOTES, 'UTF-8') ?></p>
                            <div class="file-actions">
                                <a class="download" href="<?= htmlspecialchars($url, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer">Ouvrir</a>
                                <form class="delete-form" method="post" onsubmit="return confirm('Supprimer ce fichier ?');">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                    <button class="delete-button" type="submit" name="delete" value="<?= htmlspecialchars($nom, ENT_QUOTES, 'UTF-8') ?>">Supprimer</button>
                                </form>
                            </div>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>
</main>
</body>
</html>
