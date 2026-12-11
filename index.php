<?php
require_once 'db.php';
$message = '';
$editData = null;

// 1. DELETE (Suppression via ?delete=ID)
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM etudiants WHERE id = ?");
    $stmt->execute([(int)$_GET['delete']]);
    $message = "Étudiant supprimé avec succès.";
}

// 2. Préparation de l'UPDATE (Chargement des données via ?edit=ID)
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM etudiants WHERE id = ?");
    $stmt->execute([(int)$_GET['edit']]);
    $editData = $stmt->fetch(PDO::FETCH_ASSOC);
}

// 3. CREATE ou UPDATE (Traitement du formulaire POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $email = trim($_POST['email']);
    $filiere = trim($_POST['filiere']);

    if (!empty($_POST['id'])) {
        // Mise à jour (UPDATE)
        $stmt = $pdo->prepare("UPDATE etudiants SET nom=?, prenom=?, email=?, filiere=? WHERE id=?");
        $stmt->execute([$nom, $prenom, $email, $filiere, (int)$_POST['id']]);
        $message = "Informations mises à jour.";
    } else {
        // Ajout (CREATE)
        $stmt = $pdo->prepare("INSERT INTO etudiants (nom, prenom, email, filiere) VALUES (?, ?, ?, ?)");
        $stmt->execute([$nom, $prenom, $email, $filiere]);
        $message = "Nouvel étudiant ajouté.";
    }
}

// 4. READ (Lecture avec filtre de recherche et tri sécurisé)
$search = $_GET['search'] ?? '';
$colonnesAutorisees = ['id', 'nom', 'prenom', 'filiere'];
$sort = in_array($_GET['sort'] ?? '', $colonnesAutorisees) ? $_GET['sort'] : 'id';
$order = (($_GET['order'] ?? '') === 'DESC') ? 'DESC' : 'ASC';
$nextOrder = ($order === 'ASC') ? 'DESC' : 'ASC';

$sql = "SELECT * FROM etudiants WHERE nom LIKE ? OR prenom LIKE ? OR filiere LIKE ? ORDER BY $sort $order";
$stmt = $pdo->prepare($sql);
$stmt->execute(["%$search%", "%$search%", "%$search%"]);
$etudiants = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#183c32">
    <title>Annuaire étudiant - Campus Atlas</title>
    <style>
        :root {
            color-scheme: light;
            --ink: #20352f;
            --muted: #74817a;
            --green: #245c49;
            --green-dark: #183c32;
            --red: #c94b43;
            --sand: #f4f1e9;
            --line: #e7e9e2;
            --white: #fff;
        }

        * { box-sizing: border-box; }
        body {
            margin: 0;
            background: var(--sand);
            color: var(--ink);
            font-family: Inter, "Segoe UI", Arial, sans-serif;
            line-height: 1.5;
        }
        a { color: inherit; }
        .hero {
            position: relative;
            overflow: hidden;
            padding: 34px 24px 70px;
            background:
                radial-gradient(circle at 88% 18%, rgba(255,255,255,.09) 0 2px, transparent 3px) 0 0 / 28px 28px,
                linear-gradient(125deg, #173b31, #245c49 68%, #2f7259);
            color: var(--white);
        }
        .hero::after {
            position: absolute;
            right: -90px;
            bottom: -240px;
            width: 420px;
            height: 420px;
            border: 1px solid rgba(255,255,255,.15);
            border-radius: 50%;
            box-shadow: 0 0 0 34px rgba(255,255,255,.035), 0 0 0 70px rgba(255,255,255,.025);
            content: "";
        }
        .hero-inner, main, .site-footer {
            width: min(1120px, calc(100% - 40px));
            margin: 0 auto;
        }
        .brandline {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 48px;
            color: rgba(255,255,255,.86);
            font-size: .78rem;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
        }
        .brand-mark {
            display: grid;
            width: 38px;
            height: 38px;
            place-items: center;
            border-radius: 12px;
            background: var(--red);
            color: var(--white);
            font-size: 1.1rem;
            letter-spacing: 0;
        }
        .eyebrow {
            margin: 0 0 10px;
            color: #b7d5c3;
            font-size: .72rem;
            font-weight: 800;
            letter-spacing: .16em;
            text-transform: uppercase;
        }
        .hero h1 {
            max-width: 720px;
            margin: 0;
            font-family: Georgia, "Times New Roman", serif;
            font-size: clamp(2.5rem, 6vw, 4.8rem);
            font-weight: 500;
            letter-spacing: -.045em;
            line-height: 1.02;
        }
        .hero h1 em { color: #e9c98d; font-weight: 500; }
        .hero-copy {
            max-width: 560px;
            margin: 20px 0 28px;
            color: rgba(255,255,255,.76);
        }
        .hero-footer {
            display: flex;
            gap: 12px 24px;
            flex-wrap: wrap;
            color: rgba(255,255,255,.72);
            font-size: .82rem;
        }
        .hero-footer span + span::before {
            margin-right: 24px;
            color: #e9c98d;
            content: "•";
        }
        main { padding: 42px 0 56px; }
        .section-heading {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 22px;
        }
        .section-heading h2 {
            margin: 0;
            font-family: Georgia, "Times New Roman", serif;
            font-size: clamp(1.8rem, 4vw, 2.45rem);
            font-weight: 500;
            letter-spacing: -.03em;
        }
        .section-heading .eyebrow { color: var(--red); }
        .section-note { margin: 6px 0 0; color: var(--muted); }
        .count-pill {
            flex: 0 0 auto;
            padding: 10px 15px;
            border: 1px solid #dfe5dc;
            border-radius: 999px;
            background: rgba(255,255,255,.72);
            color: var(--green);
            font-size: .83rem;
            font-weight: 700;
        }
        .count-pill strong { margin-right: 4px; font-size: 1rem; }
        .message {
            margin: 0 0 20px;
            padding: 13px 16px;
            border: 1px solid #b9d7c2;
            border-radius: 12px;
            background: #eaf5ec;
            color: #28603e;
            font-weight: 700;
        }
        .workspace-grid {
            display: grid;
            grid-template-columns: minmax(270px, .75fr) minmax(0, 1.6fr);
            align-items: start;
            gap: 20px;
        }
        .card {
            overflow: hidden;
            border: 1px solid rgba(32,53,47,.07);
            border-radius: 18px;
            background: var(--white);
            box-shadow: 0 14px 40px rgba(34,54,44,.055);
        }
        .card-heading { padding: 22px 24px 16px; }
        .card-heading h3 {
            margin: 0;
            font-size: 1.12rem;
            letter-spacing: -.02em;
        }
        .card-heading p { margin: 5px 0 0; color: var(--muted); font-size: .88rem; }
        .student-form { padding: 0 24px 24px; }
        .field { display: grid; gap: 7px; margin: 0 0 15px; }
        .field label { color: #45554d; font-size: .8rem; font-weight: 700; }
        input {
            width: 100%;
            min-height: 44px;
            padding: 10px 12px;
            border: 1px solid #dfe4de;
            border-radius: 10px;
            outline: none;
            background: #fcfdfb;
            color: var(--ink);
            font: inherit;
        }
        input:focus {
            border-color: #4a8b6b;
            box-shadow: 0 0 0 3px rgba(74,139,107,.13);
        }
        input::placeholder { color: #a0aaa3; }
        .form-actions { display: flex; align-items: center; gap: 14px; margin-top: 20px; }
        .button {
            display: inline-flex;
            min-height: 44px;
            align-items: center;
            justify-content: center;
            padding: 0 18px;
            border: 0;
            border-radius: 10px;
            background: var(--green);
            color: var(--white);
            cursor: pointer;
            font: inherit;
            font-size: .88rem;
            font-weight: 700;
            transition: background .18s ease, transform .18s ease;
        }
        .button:hover { transform: translateY(-1px); background: var(--green-dark); }
        .cancel-link, .sort-link, .action-link { text-decoration: none; }
        .cancel-link { color: var(--muted); font-size: .88rem; }
        .directory-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }
        .directory-heading .card-heading { padding-bottom: 18px; }
        .search-form { display: flex; gap: 9px; padding: 0 24px 18px; }
        .search-form input { flex: 1; min-width: 0; }
        .search-form .button { min-height: 44px; }
        .reset-link { align-self: center; color: var(--muted); font-size: .82rem; }
        .table-wrap { overflow-x: auto; border-top: 1px solid var(--line); }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        th, td { padding: 14px 16px; border-bottom: 1px solid var(--line); white-space: nowrap; }
        th {
            background: #f8faf7;
            color: #78857d;
            font-size: .7rem;
            font-weight: 800;
            letter-spacing: .08em;
            text-transform: uppercase;
        }
        td { color: #3c4c44; font-size: .86rem; }
        tbody tr:last-child td { border-bottom: 0; }
        tbody tr:hover { background: #fbfcfa; }
        .sort-link { color: inherit; }
        .student-name { color: var(--ink); font-weight: 700; }
        .student-email { color: var(--muted); }
        .row-actions { display: flex; align-items: center; gap: 12px; }
        .action-link { color: var(--green); font-size: .8rem; font-weight: 700; }
        .delete-link { color: var(--red); }
        .empty-state { padding: 28px 16px; color: var(--muted); text-align: center; }
        .site-footer {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 20px 0 28px;
            border-top: 1px solid #e1e3dc;
            color: var(--muted);
            font-size: .78rem;
        }
        @media (max-width: 850px) {
            .workspace-grid { grid-template-columns: 1fr; }
            .student-form { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 0 14px; }
            .student-form input[type="hidden"] { display: none; }
            .form-actions { grid-column: 1 / -1; }
        }
        @media (max-width: 560px) {
            .hero { padding: 24px 0 48px; }
            .hero-inner, main, .site-footer { width: min(100% - 28px, 1120px); }
            .brandline { margin-bottom: 36px; }
            main { padding-top: 30px; }
            .section-heading { align-items: start; flex-direction: column; }
            .student-form { display: block; }
            .directory-heading { align-items: start; }
            .search-form { flex-wrap: wrap; padding-right: 16px; padding-left: 16px; }
            .search-form input { flex-basis: 100%; }
            .card-heading { padding-right: 16px; padding-left: 16px; }
            .student-form { padding-right: 16px; padding-left: 16px; }
            .site-footer { flex-direction: column; }
        }
    </style>
</head>
<body>
    <header class="hero">
        <div class="hero-inner">
            <div class="brandline"><span class="brand-mark">✦</span><span>Campus Atlas · Maroc</span></div>
            <p class="eyebrow">L'annuaire des talents</p>
            <h1>Un campus,<br><em>mille horizons.</em></h1>
            <p class="hero-copy">Retrouvez les étudiants et les parcours qui font grandir la communauté.</p>
            <div class="hero-footer"><span>Safi · Fès · Marrakech</span><span>Gestion des étudiants</span></div>
        </div>
    </header>

    <main>
        <section class="section-heading">
            <div>
                <p class="eyebrow">La communauté</p>
                <h2>Annuaire étudiant</h2>
                <p class="section-note">Consultez, recherchez et gérez les profils du campus.</p>
            </div>
            <span class="count-pill"><strong><?= count($etudiants) ?></strong> résultat(s)</span>
        </section>

        <?php if ($message): ?><p class="message" role="status"><?= htmlspecialchars($message) ?></p><?php endif; ?>

        <div class="workspace-grid">
            <section class="card">
                <div class="card-heading">
                    <h3><?= $editData ? "Modifier le profil" : "Ajouter un étudiant" ?></h3>
                    <p><?= $editData ? "Mettez à jour les informations du profil." : "Créez une nouvelle fiche étudiant." ?></p>
                </div>
                <form class="student-form" method="post" action="index.php">
                    <input type="hidden" name="id" value="<?= htmlspecialchars($editData['id'] ?? '') ?>">
                    <div class="field">
                        <label for="nom">Nom</label>
                        <input id="nom" type="text" name="nom" placeholder="Ex. El Amrani" required value="<?= htmlspecialchars($editData['nom'] ?? '') ?>">
                    </div>
                    <div class="field">
                        <label for="prenom">Prénom</label>
                        <input id="prenom" type="text" name="prenom" placeholder="Ex. Salma" required value="<?= htmlspecialchars($editData['prenom'] ?? '') ?>">
                    </div>
                    <div class="field">
                        <label for="email">Adresse e-mail</label>
                        <input id="email" type="email" name="email" placeholder="nom@exemple.test" required value="<?= htmlspecialchars($editData['email'] ?? '') ?>">
                    </div>
                    <div class="field">
                        <label for="filiere">Filière</label>
                        <input id="filiere" type="text" name="filiere" placeholder="Ex. Génie logiciel" required value="<?= htmlspecialchars($editData['filiere'] ?? '') ?>">
                    </div>
                    <div class="form-actions">
                        <button class="button" type="submit"><?= $editData ? "Enregistrer les changements" : "Ajouter le profil" ?></button>
                        <?php if ($editData): ?><a class="cancel-link" href="index.php">Annuler</a><?php endif; ?>
                    </div>
                </form>
            </section>

            <section class="card">
                <div class="directory-heading">
                    <div class="card-heading">
                        <h3>Les étudiants</h3>
                        <p>Les profils enregistrés dans la base de données.</p>
                    </div>
                </div>
                <form class="search-form" method="get" action="index.php">
                    <input type="text" name="search" aria-label="Recherche" placeholder="Nom, prénom ou filière..." value="<?= htmlspecialchars($search) ?>">
                    <button class="button" type="submit">Rechercher</button>
                    <?php if ($search): ?><a class="reset-link" href="index.php">Effacer</a><?php endif; ?>
                </form>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th><a class="sort-link" href="?sort=id&order=<?= $nextOrder ?>&search=<?= urlencode($search) ?>">ID ↕</a></th>
                                <th><a class="sort-link" href="?sort=nom&order=<?= $nextOrder ?>&search=<?= urlencode($search) ?>">Nom ↕</a></th>
                                <th><a class="sort-link" href="?sort=prenom&order=<?= $nextOrder ?>&search=<?= urlencode($search) ?>">Prénom ↕</a></th>
                                <th>E-mail</th>
                                <th><a class="sort-link" href="?sort=filiere&order=<?= $nextOrder ?>&search=<?= urlencode($search) ?>">Filière ↕</a></th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!$etudiants): ?>
                            <tr><td class="empty-state" colspan="6">Aucun étudiant ne correspond à cette recherche.</td></tr>
                            <?php endif; ?>
                            <?php foreach ($etudiants as $e): ?>
                            <tr>
                                <td><?= (int)$e['id'] ?></td>
                                <td class="student-name"><?= htmlspecialchars($e['nom']) ?></td>
                                <td><?= htmlspecialchars($e['prenom']) ?></td>
                                <td class="student-email"><?= htmlspecialchars($e['email']) ?></td>
                                <td><?= htmlspecialchars($e['filiere']) ?></td>
                                <td>
                                    <div class="row-actions">
                                        <a class="action-link" href="?edit=<?= (int)$e['id'] ?>">Modifier</a>
                                        <a class="action-link delete-link" href="?delete=<?= (int)$e['id'] ?>" onclick="return confirm('Voulez-vous vraiment supprimer cet étudiant ?');">Supprimer</a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </main>

    <footer class="site-footer">
        <span>Campus Atlas · Annuaire étudiant</span>
        <span>Données de démonstration fictives</span>
    </footer>
</body>
</html>