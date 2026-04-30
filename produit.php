<?php
/* ============================================
   produit.php — Fiche produit détaillée
   PHP 5.6 compatible — sans emoji
   ============================================ */

session_start();
require 'connexion.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) { header('Location: index.php'); exit; }

$stmt = $conn->prepare("
    SELECT p.*, c.nom AS categorie_nom
    FROM produits p
    JOIN categories c ON p.id_categorie = c.id
    WHERE p.id = ?
");
$stmt->execute(array($id));
$produit = $stmt->fetch();

if (!$produit) { header('Location: index.php'); exit; }

$stmt2 = $conn->prepare("
    SELECT p.*, c.nom AS categorie_nom
    FROM produits p
    JOIN categories c ON p.id_categorie = c.id
    WHERE p.id_categorie = ? AND p.id != ?
    ORDER BY RAND()
    LIMIT 4
");
$stmt2->execute(array($produit['id_categorie'], $id));
$similaires = $stmt2->fetchAll();

$nb_panier = (!empty($_SESSION['panier'])) ? array_sum($_SESSION['panier']) : 0;
$ajout_ok  = isset($_GET['ajout']) && $_GET['ajout'] === 'ok';

function badge_cat($cat) {
    $map = array(
        'Téléphones'   => 'badge-telephone',
        'Meubles'      => 'badge-meuble',
        'Vêtements'    => 'badge-vetement',
        'Informatique' => 'badge-informatique',
        'Sport'        => 'badge-sport',
        'Beauté'       => 'badge-beaute',
        'Cuisine'      => 'badge-cuisine',
        'Livres'       => 'badge-livres',
        'Jouets'       => 'badge-jouets',
        'Jardinage'    => 'badge-jardinage',
    );
    return isset($map[$cat]) ? $map[$cat] : '';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($produit['nom']); ?> — Luxora</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .fiche-page { max-width:1100px;margin:36px auto;padding:0 24px; }
        .breadcrumb { display:flex;align-items:center;gap:8px;font-size:0.83rem;color:#999;margin-bottom:28px;flex-wrap:wrap; }
        .breadcrumb a { color:var(--pink-deep);text-decoration:none; }
        .breadcrumb a:hover { text-decoration:underline; }
        .breadcrumb .sep { color:#ddd; }
        .breadcrumb .current { color:#333;font-weight:600; }
        .fiche-grid { display:grid;grid-template-columns:1fr 1fr;gap:48px;align-items:start;background:#fff;border-radius:4px;padding:40px;box-shadow:var(--shadow-md);margin-bottom:48px; }
        .fiche-image-wrap { position:relative; }
        .fiche-image { width:100%;aspect-ratio:4/3;border-radius:4px;overflow:hidden;background:var(--gris-soft);display:flex;align-items:center;justify-content:center; }
        .fiche-image img { width:100%;height:100%;object-fit:cover;display:block; }
        .fiche-image .txt-placeholder { font-size:0.85rem;letter-spacing:2px;text-transform:uppercase;color:var(--gris-text); }
        .stock-badge { position:absolute;top:14px;right:14px;padding:6px 14px;border-radius:2px;font-size:0.75rem;font-weight:700;letter-spacing:0.5px;text-transform:uppercase; }
        .stock-badge.dispo { background:rgba(22,163,74,0.9);color:#fff; }
        .stock-badge.rupture { background:rgba(220,38,38,0.9);color:#fff; }
        .fiche-nom { font-family:'Cormorant Garamond',serif;font-size:2rem;font-weight:700;color:var(--noir);line-height:1.2;margin-bottom:16px; }
        .fiche-prix-wrap { display:flex;align-items:baseline;gap:10px;margin-bottom:24px; }
        .fiche-prix { font-size:2.2rem;font-weight:800;color:var(--pink-deep);letter-spacing:-1px; }
        .fiche-prix-devise { font-size:1.1rem;color:var(--pink-deep);font-weight:600; }
        .fiche-sep { border:none;border-top:1px solid var(--gris-bord);margin:20px 0; }
        .fiche-desc-label { font-size:0.75rem;font-weight:700;text-transform:uppercase;letter-spacing:1.5px;color:#aaa;margin-bottom:10px; }
        .fiche-desc { font-size:0.95rem;color:var(--gris-text);line-height:1.75;margin-bottom:28px; }
        .fiche-stock-info { display:flex;align-items:center;gap:8px;font-size:0.85rem;margin-bottom:24px;padding:10px 14px;background:var(--gris-soft);border-radius:4px;border-left:3px solid currentColor; }
        .fiche-stock-info.ok { color:#166534; }
        .fiche-stock-info.low { color:#92400e; }
        .fiche-stock-info.out { color:#991b1b; }
        .btn-add-cart { display:flex;align-items:center;justify-content:center;gap:10px;width:100%;padding:17px 24px;background:var(--noir);color:#fff;border:none;border-radius:2px;font-size:1rem;font-weight:700;letter-spacing:1px;text-transform:uppercase;cursor:pointer;text-decoration:none;transition:background var(--transition);margin-bottom:12px; }
        .btn-add-cart:hover { background:var(--pink-dark); }
        .btn-add-cart.disabled { background:#ccc;cursor:not-allowed; }
        .btn-back { display:flex;align-items:center;justify-content:center;gap:8px;width:100%;padding:13px 24px;background:transparent;color:var(--noir);border:1.5px solid var(--gris-bord);border-radius:2px;font-size:0.88rem;font-weight:600;letter-spacing:0.5px;cursor:pointer;text-decoration:none;transition:all var(--transition); }
        .btn-back:hover { border-color:var(--noir);background:var(--gris-soft); }
        .toast { position:fixed;bottom:30px;right:30px;background:var(--noir);color:#fff;padding:14px 22px;border-radius:4px;font-size:0.9rem;font-weight:500;box-shadow:var(--shadow-md);z-index:9999; }
        .similaires-titre { font-family:'Cormorant Garamond',serif;font-size:1.5rem;color:var(--noir);margin-bottom:20px;letter-spacing:1px;text-transform:uppercase; }
        @media (max-width:768px) { .fiche-grid { grid-template-columns:1fr;gap:28px;padding:24px; } .fiche-nom { font-size:1.5rem; } .fiche-prix { font-size:1.7rem; } }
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

<div class="fiche-page">

    <div class="breadcrumb">
        <a href="index.php">Accueil</a>
        <span class="sep">›</span>
        <a href="index.php?categorie=<?php echo $produit['id_categorie']; ?>">
            <?php echo htmlspecialchars($produit['categorie_nom']); ?>
        </a>
        <span class="sep">›</span>
        <span class="current"><?php echo htmlspecialchars($produit['nom']); ?></span>
    </div>

    <div class="fiche-grid">

        <div class="fiche-image-wrap">
            <div class="fiche-image">
                <?php
                $img_path = 'images/' . $produit['image'];
                $has_img  = !empty($produit['image']) && file_exists($img_path);
                ?>
                <?php if ($has_img): ?>
                    <img src="<?php echo htmlspecialchars($img_path); ?>" alt="<?php echo htmlspecialchars($produit['nom']); ?>">
                <?php else: ?>
                    <span class="txt-placeholder"><?php echo htmlspecialchars($produit['categorie_nom']); ?></span>
                <?php endif; ?>
            </div>

            <?php if ($produit['stock'] > 0): ?>
                <span class="stock-badge dispo">En stock</span>
            <?php else: ?>
                <span class="stock-badge rupture">Rupture</span>
            <?php endif; ?>
        </div>

        <div class="fiche-infos">

            <div class="fiche-categorie" style="margin-bottom:12px;">
                <span class="badge-categorie <?php echo badge_cat($produit['categorie_nom']); ?>">
                    <?php echo htmlspecialchars($produit['categorie_nom']); ?>
                </span>
            </div>

            <h1 class="fiche-nom"><?php echo htmlspecialchars($produit['nom']); ?></h1>

            <div class="fiche-prix-wrap">
                <span class="fiche-prix"><?php echo number_format($produit['prix'], 2); ?></span>
                <span class="fiche-prix-devise">DT</span>
            </div>

            <hr class="fiche-sep">

            <?php if (!empty($produit['description'])): ?>
            <div class="fiche-desc-label">Description</div>
            <p class="fiche-desc"><?php echo nl2br(htmlspecialchars($produit['description'])); ?></p>
            <?php endif; ?>

            <?php if ($produit['stock'] > 10): ?>
                <div class="fiche-stock-info ok">En stock — <?php echo $produit['stock']; ?> disponibles</div>
            <?php elseif ($produit['stock'] > 0): ?>
                <div class="fiche-stock-info low">Plus que <?php echo $produit['stock']; ?> en stock</div>
            <?php else: ?>
                <div class="fiche-stock-info out">Rupture de stock</div>
            <?php endif; ?>

            <?php if ($produit['stock'] > 0): ?>
                <a href="panier_actions.php?action=ajouter&id=<?php echo $produit['id']; ?>&from=produit" class="btn-add-cart">
                    Ajouter au panier
                </a>
            <?php else: ?>
                <span class="btn-add-cart disabled">Indisponible</span>
            <?php endif; ?>

            <a href="index.php" class="btn-back">Retour au catalogue</a>

        </div>
    </div>

    <?php if (!empty($similaires)): ?>
    <div>
        <h2 class="similaires-titre">Produits similaires</h2>
        <div class="grille-produits">
            <?php foreach ($similaires as $s): ?>
            <div class="carte-produit">
                <?php
                $sim_img = 'images/' . $s['image'];
                $sim_has = !empty($s['image']) && file_exists($sim_img);
                ?>
                <?php if ($sim_has): ?>
                    <img src="<?php echo htmlspecialchars($sim_img); ?>" alt="<?php echo htmlspecialchars($s['nom']); ?>" loading="lazy">
                <?php else: ?>
                    <div class="carte-img-placeholder" style="background:var(--gris-soft);display:flex;align-items:center;justify-content:center;color:var(--gris-text);font-size:0.75rem;letter-spacing:1px;text-transform:uppercase;aspect-ratio:4/3;"><?php echo htmlspecialchars($s['categorie_nom']); ?></div>
                <?php endif; ?>

                <div class="carte-body">
                    <span class="badge-categorie <?php echo badge_cat($s['categorie_nom']); ?>">
                        <?php echo htmlspecialchars($s['categorie_nom']); ?>
                    </span>
                    <h3><?php echo htmlspecialchars($s['nom']); ?></h3>
                    <?php if (!empty($s['description'])): ?>
                        <p><?php echo htmlspecialchars(mb_substr($s['description'], 0, 70)); ?>…</p>
                    <?php endif; ?>
                    <div class="prix"><?php echo number_format($s['prix'], 2); ?> DT</div>

                    <a href="produit.php?id=<?php echo $s['id']; ?>" class="btn btn-outline" style="width:100%;justify-content:center;text-decoration:none;display:flex;margin-bottom:8px;">
                        Voir le produit
                    </a>

                    <?php if ($s['stock'] > 0): ?>
                        <a href="panier_actions.php?action=ajouter&id=<?php echo $s['id']; ?>" class="btn btn-primary" style="width:100%;justify-content:center;text-decoration:none;display:flex;">
                            Ajouter
                        </a>
                    <?php else: ?>
                        <button class="btn btn-outline" disabled style="width:100%;cursor:not-allowed;opacity:.5;">Rupture</button>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

</div>

<footer>
    <p>Luxora — Projet 2LiG3</p>
</footer>

<?php if ($ajout_ok): ?>
<div class="toast" id="toast">Produit ajouté au panier</div>
<script>
setTimeout(function() {
    var t = document.getElementById('toast');
    if (t) t.parentNode.removeChild(t);
}, 3100);
</script>
<?php endif; ?>

</body>
</html>
