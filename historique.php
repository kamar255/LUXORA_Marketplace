<?php

session_start();
require 'connexion.php';

if (!isset($_SESSION['client_id'])) {
    header('Location: login.php');
    exit;
}

$id_client = (int)$_SESSION['client_id'];

$stmt = $conn->prepare("
    SELECT c.*, l.type AS livraison_type, l.delai, l.prix AS frais_livraison
    FROM commandes c
    LEFT JOIN livraisons l ON c.id_livraison = l.id
    WHERE c.id_client = ?
    ORDER BY c.date_commande DESC
");
$stmt->execute(array($id_client));
$commandes = $stmt->fetchAll();

$details_par_commande = array();
foreach ($commandes as $cmd) {
    $sd = $conn->prepare("
        SELECT dc.*, p.nom AS produit_nom, p.image, cat.nom AS categorie_nom
        FROM details_commande dc
        LEFT JOIN produits p     ON dc.id_produit  = p.id
        LEFT JOIN categories cat ON p.id_categorie = cat.id
        WHERE dc.id_commande = ?
    ");
    $sd->execute(array($cmd['id']));
    $details_par_commande[$cmd['id']] = $sd->fetchAll();
}

$nb_panier = !empty($_SESSION['panier']) ? array_sum($_SESSION['panier']) : 0;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Mes commandes — Luxora</title>
<link rel="stylesheet" href="style.css">
<style>
.historique-page { max-width:900px;margin:40px auto;padding:0 20px; }
.page-header { display:flex;align-items:center;justify-content:space-between;margin-bottom:32px;flex-wrap:wrap;gap:12px; }
.page-header h2 { font-family:'Cormorant Garamond',serif;font-size:2rem;color:var(--noir);letter-spacing:2px;text-transform:uppercase; }
.page-header p { color:var(--gris-text);font-size:0.9rem;margin-top:4px; }
.commande-card { background:#fff;border:1.5px solid var(--gris-bord);border-radius:4px;margin-bottom:20px;overflow:hidden;transition:box-shadow var(--transition); }
.commande-card:hover { box-shadow:var(--shadow-md); }
.cmd-header { display:flex;align-items:center;justify-content:space-between;padding:16px 24px;background:var(--gris-soft);border-bottom:1px solid var(--gris-bord);flex-wrap:wrap;gap:10px; }
.cmd-date { font-size:0.82rem;color:var(--gris-text); }
.cmd-badge { display:inline-flex;align-items:center;gap:6px;background:var(--blanc);color:var(--noir);padding:4px 14px;border-radius:2px;font-size:0.73rem;font-weight:700;border:1.5px solid var(--gris-bord);letter-spacing:0.5px;text-transform:uppercase; }
.cmd-total-header { font-weight:700;font-size:1rem;color:var(--noir); }
.cmd-body { padding:20px 24px; }
.produit-ligne { display:flex;align-items:center;gap:14px;padding:10px 0;border-bottom:1px solid var(--gris-soft); }
.produit-ligne:last-child { border-bottom:none; }
.produit-cat { display:inline-block;padding:2px 8px;background:var(--gris-soft);border-radius:2px;font-size:0.7rem;letter-spacing:0.5px;text-transform:uppercase;color:var(--gris-text);flex-shrink:0; }
.produit-info { flex:1; }
.produit-info .p-nom { font-weight:600;font-size:0.9rem;color:var(--noir); }
.produit-info .p-qte { font-size:0.8rem;color:var(--gris-text);margin-top:2px; }
.produit-prix { font-weight:700;font-size:0.9rem;color:var(--noir);white-space:nowrap; }
.cmd-footer { display:flex;align-items:center;justify-content:flex-end;padding:12px 24px;background:var(--cream);border-top:1px solid var(--gris-bord);flex-wrap:wrap;gap:10px; }
.cmd-adresse { font-size:0.82rem;color:var(--gris-text); }
.cmd-adresse strong { color:var(--noir); }
.empty-state { text-align:center;padding:80px 20px;color:var(--gris-text); }
.empty-state h3 { font-family:'Cormorant Garamond',serif;font-size:1.5rem;color:var(--noir);margin-bottom:12px;letter-spacing:1px; }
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

<div class="historique-page">

<div class="page-header">
    <div>
        <h2>Mes commandes</h2>
        <p><?php echo count($commandes); ?> commande(s) passée(s)</p>
    </div>
    <a href="index.php" class="btn btn-outline">Retour au catalogue</a>
</div>

<?php if (empty($commandes)): ?>

<div class="empty-state">
    <h3>Aucune commande pour l'instant</h3>
    <p style="margin-bottom:24px;">Parcourez notre catalogue pour passer votre première commande.</p>
    <a href="index.php" class="btn btn-primary">Voir le catalogue</a>
</div>

<?php else: ?>

<?php foreach ($commandes as $cmd): ?>

<div class="commande-card">
<div class="cmd-header">
    <div>
        <div class="cmd-date"><?php echo date('d/m/Y à H:i', strtotime($cmd['date_commande'])); ?></div>
    </div>
    <span class="cmd-badge">Validée</span>
    <div class="cmd-total-header"><?php echo number_format($cmd['total'], 2); ?> DT</div>
</div>

<div class="cmd-body">
<?php
$details = isset($details_par_commande[$cmd['id']]) ? $details_par_commande[$cmd['id']] : array();
foreach ($details as $d):
?>
<div class="produit-ligne">
    <span class="produit-cat"><?php echo htmlspecialchars(isset($d['categorie_nom']) ? $d['categorie_nom'] : '—'); ?></span>
    <div class="produit-info">
        <div class="p-nom"><?php echo htmlspecialchars(isset($d['produit_nom']) ? $d['produit_nom'] : 'Produit supprimé'); ?></div>
        <div class="p-qte">Quantité : <?php echo (int)$d['quantite']; ?></div>
    </div>
    <div class="produit-prix"><?php echo number_format($d['prix_unitaire'] * $d['quantite'], 2); ?> DT</div>
</div>
<?php endforeach; ?>
</div>

<?php
$prenom_dest = isset($cmd['prenom_destinataire']) ? $cmd['prenom_destinataire'] : '';
$nom_dest    = isset($cmd['nom_destinataire'])    ? $cmd['nom_destinataire']    : '';
$ville_dest  = isset($cmd['ville'])               ? $cmd['ville']               : '';
$cp_dest     = isset($cmd['code_postal'])         ? $cmd['code_postal']         : '';
$tel_dest    = isset($cmd['telephone'])           ? $cmd['telephone']           : '';
?>

<?php if ($ville_dest || $nom_dest): ?>
<div class="cmd-footer">
<div class="cmd-adresse">
    <?php if ($nom_dest || $prenom_dest): ?>
        <strong><?php echo htmlspecialchars(trim($prenom_dest.' '.$nom_dest)); ?></strong> &mdash;
    <?php endif; ?>
    <?php if ($ville_dest): ?>
        <?php echo htmlspecialchars($ville_dest); ?><?php echo $cp_dest ? ' '.htmlspecialchars($cp_dest) : ''; ?>
    <?php endif; ?>
    <?php if ($tel_dest): ?>
        &mdash; <?php echo htmlspecialchars($tel_dest); ?>
    <?php endif; ?>
</div>
</div>
<?php endif; ?>

</div>

<?php endforeach; ?>
<?php endif; ?>

</div>

<footer><p>Luxora — Projet 2LiG3</p></footer>

</body>
</html>
