<?php

session_start();
require 'connexion.php';

$categories = $conn->query("SELECT * FROM categories ORDER BY nom")->fetchAll();

$id_cat = isset($_GET['categorie']) ? (int)$_GET['categorie'] : null;
$search = isset($_GET['q'])         ? trim($_GET['q'])         : '';
$tri    = isset($_GET['tri'])       ? $_GET['tri']             : 'nom_asc';

$order_map = array(
    'prix_asc'  => 'p.prix ASC',
    'prix_desc' => 'p.prix DESC',
    'nom_asc'   => 'p.nom ASC',
    'nom_desc'  => 'p.nom DESC',
);
$order_sql = isset($order_map[$tri]) ? $order_map[$tri] : 'p.nom ASC';

$where  = array();
$params = array();

if ($id_cat) {
    $where[]  = 'p.id_categorie = ?';
    $params[] = $id_cat;
}
if ($search !== '') {
    $where[]  = '(p.nom LIKE ? OR p.description LIKE ?)';
    $params[] = '%' . $search . '%';
    $params[] = '%' . $search . '%';
}

$sql = "
    SELECT p.*, c.nom AS categorie_nom
    FROM produits p
    JOIN categories c ON p.id_categorie = c.id
" . ($where ? 'WHERE ' . implode(' AND ', $where) : '') . "
    ORDER BY $order_sql
";

$stmt = $conn->prepare($sql);
$stmt->execute($params);
$produits = $stmt->fetchAll();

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

$nb_panier = (!empty($_SESSION['panier'])) ? array_sum($_SESSION['panier']) : 0;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Luxora — Marketplace</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- TOP BAR -->
<div class="top-bar">
  <div>(+216) 21 161 000</div>
  <div class="top-center">Livraison gratuite à partir de 1000 DT d'achat</div>
  <div class="top-right">
    <?php if (isset($_SESSION['client_id'])): ?>
      <a href="historique.php">Mes commandes</a>
      <a href="logout.php">Déconnexion</a>
    <?php else: ?>
      <a href="login.php">Connexion</a>
    <?php endif; ?>
  </div>
</div>

<!-- HEADER -->
<header class="site-header" style="position:relative;">
  <div class="header-actions">
    <?php if (isset($_SESSION['client_id'])): ?>
      <a href="historique.php"><span>Commandes</span></a>
      <a href="#"><span><?php echo htmlspecialchars($_SESSION['client_nom']); ?></span></a>
    <?php else: ?>
      <a href="login.php"><span>Mon compte</span></a>
    <?php endif; ?>
  </div>
  <div style="text-align:center;">
    <a href="index.php" class="nav-logo">Lux<span>ora</span></a>
    <div class="logo-tagline">Le beau à portée de clic</div>
  </div>
  <form method="GET" action="index.php" class="header-search">
    <?php if ($id_cat): ?>
      <input type="hidden" name="categorie" value="<?php echo $id_cat; ?>">
    <?php endif; ?>
    <input type="text" name="q" placeholder="Rechercher un produit..." value="<?php echo htmlspecialchars($search); ?>">
    <button type="submit">Rechercher</button>
  </form>
</header>

<!-- NAV CATÉGORIES -->
<nav class="main-nav">
  <a href="index.php<?php echo $search ? '?q='.urlencode($search) : ''; ?>" class="<?php echo !$id_cat ? 'active' : ''; ?>">Tous</a>
  <?php foreach ($categories as $cat): ?>
    <a href="?categorie=<?php echo $cat['id']; ?><?php echo $search ? '&q='.urlencode($search) : ''; ?>"
       class="<?php echo $id_cat == $cat['id'] ? 'active' : ''; ?>">
      <?php echo htmlspecialchars($cat['nom']); ?>
    </a>
  <?php endforeach; ?>
  <a href="panier.php" class="nav-cart-btn">
    Panier
    <?php if ($nb_panier > 0): ?>
      <span class="badge-nav"><?php echo $nb_panier; ?></span>
    <?php endif; ?>
  </a>
</nav>

<!-- HERO -->
<section class="hero">
  <h1>Bienvenue sur <em>Luxora</em></h1>
  <p>Des produits élégants et modernes pour sublimer votre quotidien.</p>
  <a href="#produits" class="btn btn-blanc">Découvrir les produits</a>
</section>

<div class="container" id="produits">

  <div class="section-label">
    <?php
    if ($id_cat) {
        $nomCat = '';
        foreach ($categories as $c) { if ($c['id'] == $id_cat) $nomCat = $c['nom']; }
        echo htmlspecialchars(strtoupper($nomCat));
    } elseif ($search) {
        echo 'RÉSULTATS';
    } else {
        echo 'NOS PRODUITS';
    }
    ?>
  </div>

  <p class="nb-resultats">
    <?php echo count($produits); ?> produit(s) trouvé(s)
    <?php if ($search) echo ' pour <strong>"'.htmlspecialchars($search).'"</strong>'; ?>
  </p>

  <?php if (empty($produits)): ?>
    <div class="alerte alerte-info" style="text-align:center;margin-top:30px;">
      Aucun produit disponible. Essayez une autre recherche ou catégorie.
    </div>
  <?php endif; ?>

  <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;padding:0 0 16px;">
    <div class="filtres" style="padding:0;flex-wrap:wrap;">
      <?php
        $base_tri    = ($tri !== 'nom_asc') ? '&tri='.$tri : '';
        $base_search = $search ? '&q='.urlencode($search) : '';
      ?>
      <a href="index.php?<?php echo ltrim($base_search.$base_tri,'&'); ?>"
         class="filtre-btn <?php echo !$id_cat ? 'actif' : ''; ?>">Tous</a>
      <?php foreach ($categories as $cat): ?>
        <a href="?categorie=<?php echo $cat['id'].$base_search.$base_tri; ?>"
           class="filtre-btn <?php echo $id_cat == $cat['id'] ? 'actif' : ''; ?>">
          <?php echo htmlspecialchars($cat['nom']); ?>
        </a>
      <?php endforeach; ?>
      <?php if ($search): ?>
        <a href="index.php<?php echo $id_cat ? '?categorie='.$id_cat : ''; ?>" class="filtre-btn">Effacer</a>
      <?php endif; ?>
    </div>

    <div style="display:flex;align-items:center;gap:10px;white-space:nowrap;">
      <label for="select-tri" style="font-size:0.82rem;color:#888;font-weight:500;">Trier par :</label>
      <select id="select-tri" onchange="applySort(this.value)"
              style="padding:8px 36px 8px 14px;border:1.5px solid #e0e0e0;border-radius:4px;
                     font-size:0.88rem;color:#111;background:#fff;cursor:pointer;
                     box-shadow:0 1px 4px rgba(0,0,0,0.07);">
        <option value="nom_asc"   <?php echo $tri==='nom_asc'   ? 'selected' : ''; ?>>Nom, A à Z</option>
        <option value="nom_desc"  <?php echo $tri==='nom_desc'  ? 'selected' : ''; ?>>Nom, Z à A</option>
        <option value="prix_asc"  <?php echo $tri==='prix_asc'  ? 'selected' : ''; ?>>Prix croissant</option>
        <option value="prix_desc" <?php echo $tri==='prix_desc' ? 'selected' : ''; ?>>Prix décroissant</option>
      </select>
    </div>
  </div>

  <script>
  function applySort(val) {
    var href = window.location.href;
    href = href.replace(/[?&]tri=[^&]*/g, '');
    if (href.indexOf('?') === -1) {
      href = href + '?tri=' + val;
    } else {
      href = href + '&tri=' + val;
    }
    window.location.href = href;
  }
  </script>

  <div class="grille-produits">
    <?php foreach ($produits as $p): ?>
      <div class="carte-produit">
        <span class="badge-nouveau <?php echo badge_cat($p['categorie_nom']); ?>" style="background:var(--gris-soft);color:var(--gris-text);font-size:0.65rem;letter-spacing:1px;font-weight:700;text-transform:uppercase;">
          <?php echo htmlspecialchars($p['categorie_nom']); ?>
        </span>

        <?php
          $img_path = 'images/' . $p['image'];
          $has_img  = !empty($p['image']) && file_exists($img_path);
        ?>
        <?php if ($has_img): ?>
          <img src="<?php echo htmlspecialchars($img_path); ?>" alt="<?php echo htmlspecialchars($p['nom']); ?>" loading="lazy">
        <?php else: ?>
          <div class="carte-img-placeholder" style="background:var(--gris-soft);display:flex;align-items:center;justify-content:center;color:var(--gris-text);font-size:0.8rem;letter-spacing:1px;text-transform:uppercase;aspect-ratio:4/3;"><?php echo htmlspecialchars($p['categorie_nom']); ?></div>
        <?php endif; ?>

        <div class="carte-body">
          <span class="badge-categorie <?php echo badge_cat($p['categorie_nom']); ?>">
            <?php echo htmlspecialchars($p['categorie_nom']); ?>
          </span>
          <h3>
            <a href="produit.php?id=<?php echo $p['id']; ?>" style="text-decoration:none;color:inherit;">
              <?php echo htmlspecialchars($p['nom']); ?>
            </a>
          </h3>
          <?php if (!empty($p['description'])): ?>
            <p><?php echo htmlspecialchars(mb_substr($p['description'], 0, 70)); ?>…</p>
          <?php endif; ?>
          <div class="prix"><?php echo number_format($p['prix'], 2); ?> DT</div>
          <div class="carte-actions">
            <a href="produit.php?id=<?php echo $p['id']; ?>" class="btn btn-outline" style="width:100%;text-decoration:none;">
              Voir le produit
            </a>
            <?php if ($p['stock'] > 0): ?>
              <a href="panier_actions.php?action=ajouter&id=<?php echo $p['id']; ?>" class="btn btn-primary" style="width:100%;text-decoration:none;">
                Ajouter au panier
              </a>
            <?php else: ?>
              <button class="btn btn-outline" disabled style="width:100%;cursor:not-allowed;opacity:.45;">Rupture de stock</button>
            <?php endif; ?>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

</div>

<footer>
  <p>Luxora — Projet 2LiG3 &nbsp;|&nbsp; <?php echo count($produits); ?> produits affichés</p>
</footer>

</body>
</html>
