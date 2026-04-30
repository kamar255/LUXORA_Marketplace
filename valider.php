<?php


session_start();
require 'connexion.php';

if (!isset($_SESSION['client_id']) || empty($_SESSION['panier'])) {
    header('Location: index.php');
    exit;
}

$nom          = isset($_POST['nom'])       ? trim($_POST['nom'])       : '';
$prenom       = isset($_POST['prenom'])    ? trim($_POST['prenom'])    : '';
$tel          = isset($_POST['telephone']) ? trim($_POST['telephone']) : '';
$ville        = isset($_POST['ville'])     ? trim($_POST['ville'])     : '';
$cp           = isset($_POST['cp'])        ? trim($_POST['cp'])        : '';
$id_livraison = isset($_SESSION['id_livraison']) ? (int)$_SESSION['id_livraison'] : 0;

if (empty($nom) || empty($prenom) || empty($ville) || $id_livraison === 0) {
    header('Location: formulaire.php?erreur=champs_vides');
    exit;
}

$id_commande = null;
$erreur_db   = null;

try {
    $conn->beginTransaction();

    $id_client    = (int)$_SESSION['client_id'];
    $total_panier = 0;
    $articles     = array();

    foreach ($_SESSION['panier'] as $id_p => $qte) {
        $s = $conn->prepare("SELECT prix FROM produits WHERE id = ?");
        $s->execute(array((int)$id_p));
        $res = $s->fetch();
        if ($res) {
            $prix_u        = (float)$res['prix'];
            $total_panier += $prix_u * (int)$qte;
            $articles[]    = array('id' => (int)$id_p, 'qte' => (int)$qte, 'prix' => $prix_u);
        }
    }

    $sl = $conn->prepare("SELECT prix FROM livraisons WHERE id = ?");
    $sl->execute(array($id_livraison));
    $frais     = $sl->fetch();
    $frais_liv = $frais ? (float)$frais['prix'] : 0;
    $total_final = $total_panier + $frais_liv;

    $ins = $conn->prepare("
        INSERT INTO commandes
            (id_client, id_livraison, total, nom_destinataire, prenom_destinataire,
             telephone, ville, code_postal, date_commande)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())
    ");
    $ins->execute(array(
        $id_client, $id_livraison, $total_final,
        $nom, $prenom, $tel, $ville, $cp
    ));
    $id_commande = (int)$conn->lastInsertId();

    $ins_d = $conn->prepare("
        INSERT INTO details_commande (id_commande, id_produit, quantite, prix_unitaire)
        VALUES (?, ?, ?, ?)
    ");
    foreach ($articles as $art) {
        $ins_d->execute(array($id_commande, $art['id'], $art['qte'], $art['prix']));
    }

    $conn->commit();

    unset($_SESSION['panier']);
    unset($_SESSION['id_livraison']);

} catch (Exception $e) {
    $conn->rollBack();
    $erreur_db = $e->getMessage();
}

$nb_panier = 0;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmation — Luxora</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .confirm-page { display:flex;flex-direction:column;align-items:center;justify-content:center;min-height:60vh;padding:40px 20px; }
        .confirmation-wrapper { background:#fff;border:1.5px solid var(--gris-bord);border-radius:4px;padding:50px 44px;text-align:center;max-width:520px;width:100%;box-shadow:var(--shadow-md); }
        .confirm-mark { width:56px;height:56px;border-radius:50%;background:var(--noir);display:flex;align-items:center;justify-content:center;margin:0 auto 22px;flex-shrink:0; }
        .confirm-mark svg { width:28px;height:28px;stroke:#fff;fill:none;stroke-width:2.5;stroke-linecap:round;stroke-linejoin:round; }
        .confirm-title { font-family:'Cormorant Garamond',serif;font-size:2rem;color:var(--noir);margin-bottom:14px;letter-spacing:1px; }
        .confirm-msg { color:var(--gris-text);line-height:1.7;font-size:0.95rem;margin-bottom:30px; }
        .confirm-actions { display:flex;gap:12px;justify-content:center;flex-wrap:wrap;margin-bottom:28px; }
        .timer-bar-wrap { background:var(--gris-bord);border-radius:2px;height:3px;overflow:hidden;margin-bottom:10px; }
        .timer-bar { height:100%;background:var(--noir);border-radius:2px;width:100%;transition:width 1s linear; }
        .timer-label { font-size:0.78rem;color:#bbb;letter-spacing:0.3px; }
        .error-box { background:#fee2e2;color:#991b1b;border:1.5px solid #fca5a5;border-radius:4px;padding:28px 32px;max-width:520px;width:100%;text-align:center; }
        .error-box h2 { font-family:'Cormorant Garamond',serif;font-size:1.6rem;margin-bottom:10px; }
    </style>
</head>
<body>

<nav class="site-nav">
  <div class="nav-left">
    <a href="index.php" class="nav-logo">Lux<span>ora</span></a>
    <a href="index.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF'])==='index.php' ? 'active' : ''; ?>">Accueil</a>
    <?php if (isset($_SESSION['client_id'])): ?>
      <a href="historique.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF'])==='historique.php' ? 'active' : ''; ?>">Mes commandes</a>
    <?php endif; ?>
  </div>
  <div class="nav-right">
    <?php if (isset($_SESSION['client_id'])): ?>
      <span class="nav-user"><?php echo htmlspecialchars($_SESSION['client_nom']); ?></span>
      <a href="logout.php" class="nav-logout">Déconnexion</a>
    <?php else: ?>
      <a href="login.php" class="nav-link">Connexion</a>
    <?php endif; ?>
    <?php $_nb_nav = !empty($_SESSION['panier']) ? array_sum($_SESSION['panier']) : 0; ?>
    <a href="panier.php" class="nav-cart">
      Panier
      <?php if ($_nb_nav > 0): ?>
        <span class="badge-nav"><?php echo $_nb_nav; ?></span>
      <?php endif; ?>
    </a>
  </div>
</nav>

<div class="confirm-page">

<?php if ($erreur_db): ?>
    <div class="error-box">
        <h2>Erreur lors de la commande</h2>
        <p style="font-size:0.88rem;margin-bottom:20px;"><?php echo htmlspecialchars($erreur_db); ?></p>
        <a href="formulaire.php" class="btn btn-outline">Réessayer</a>
    </div>
<?php else: ?>
    <div class="confirmation-wrapper">
        <div class="confirm-mark">
            <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
        </div>
        <h1 class="confirm-title">Commande confirmée</h1>
        <p class="confirm-msg">
            Merci <strong><?php echo htmlspecialchars($prenom.' '.$nom); ?></strong>.<br>
            Votre commande a bien été enregistrée et sera livrée à
            <strong><?php echo htmlspecialchars($ville); ?></strong>.<br>
            Vous pouvez la retrouver dans votre historique de commandes.
        </p>
        <div class="confirm-actions">
            <a href="historique.php" class="btn btn-primary">Voir mes commandes</a>
            <a href="index.php"      class="btn btn-outline">Retour à l'accueil</a>
        </div>
        <div class="timer-bar-wrap">
            <div class="timer-bar" id="timerBar"></div>
        </div>
        <p class="timer-label">Redirection automatique dans <span id="countdown">5</span> secondes</p>
    </div>

    <script>
    var total   = 5;
    var elapsed = 0;
    var bar     = document.getElementById('timerBar');
    var count   = document.getElementById('countdown');
    var iv = setInterval(function () {
        elapsed++;
        var pct = ((total - elapsed) / total) * 100;
        bar.style.width = pct + '%';
        count.innerHTML = total - elapsed;
        if (elapsed >= total) { clearInterval(iv); window.location.href = 'index.php'; }
    }, 1000);
    </script>
<?php endif; ?>

</div>

<footer><p>Luxora — Projet 2LiG3</p></footer>

</body>
</html>
